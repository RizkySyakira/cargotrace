<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Carbon\Carbon;

class ExceptionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;
    protected User $customer;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $origin = Location::create(['name' => 'Tanjung Priok', 'code' => 'IDTPP', 'city' => 'Jakarta', 'country' => 'ID', 'latitude' => -6.1, 'longitude' => 106.8]);
        $destination = Location::create(['name' => 'Singapore', 'code' => 'SGSIN', 'city' => 'Singapore', 'country' => 'SG', 'latitude' => 1.2, 'longitude' => 103.8]);
        $carrier = Carrier::create(['name' => 'Maersk', 'code' => 'MAEU']);

        $now = Carbon::now();
        $this->shipment = Shipment::create([
            'tracking_number'         => 'CRG-EXC-0001',
            'customer_id'             => $this->customer->id,
            'carrier_id'              => $carrier->id,
            'origin_location_id'      => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type'              => 'CONTAINER_20FT',
            'total_weight_kg'         => 12000,
            'total_volume_cbm'        => 30,
            'declared_value'          => 50000,
            'currency'                => 'USD',
            'current_status'          => 'IN_TRANSIT',
            'expected_departure'      => $now->copy()->subDays(2),
            'actual_departure'        => $now->copy()->subDays(2),
            'expected_arrival'        => $now->copy()->addDays(3),
            'estimated_arrival'       => $now->copy()->addDays(3),
            'delay_status'            => 'ON_TIME',
            'delay_duration_minutes'  => 0,
            'delay_severity'          => 'NONE',
            'created_by'              => $this->operator->id,
        ]);
    }

    /**
     * TEST 1: Operator dapat melaporkan gangguan dan memicu delay (Slide 08)
     */
    public function test_operator_can_report_exception_and_trigger_delay(): void
    {
        $response = $this->actingAs($this->operator)->post(route('shipments.exceptions.store', $this->shipment->tracking_number), [
            'exception_type'         => 'WEATHER_DELAY',
            'severity'               => 'MEDIUM',
            'additional_delay_hours' => 36,
            'description'            => 'Gelombang tinggi 4 meter di Selat Karimata.',
        ]);

        $response->assertSessionHas('success');

        $freshShipment = $this->shipment->fresh();
        $this->assertEquals('DELAYED', $freshShipment->delay_status);
        $this->assertEquals('MEDIUM', $freshShipment->delay_severity);
        $this->assertGreaterThan(0, $freshShipment->delay_duration_minutes);

        $this->assertDatabaseHas('shipment_exceptions', [
            'shipment_id'    => $this->shipment->id,
            'exception_type' => 'WEATHER_DELAY',
            'severity'       => 'MEDIUM',
            'status'         => 'OPEN',
        ]);

        // Verifikasi timeline event otomatis tercatat
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $this->shipment->id,
            'event_type'  => 'EXCEPTION',
        ]);
    }

    /**
     * TEST 2: Customer tidak diizinkan melaporkan exception (403 Forbidden)
     */
    public function test_customer_cannot_report_exception(): void
    {
        $response = $this->actingAs($this->customer)->post(route('shipments.exceptions.store', $this->shipment->tracking_number), [
            'exception_type'         => 'WEATHER_DELAY',
            'severity'               => 'LOW',
            'additional_delay_hours' => 12,
            'description'            => 'Percobaan hacking customer.',
        ]);

        $response->assertStatus(403);
    }

    /**
     * TEST 3: Operator dapat menyelesaikan kendala (RESOLVED) (Slide 08)
     */
    public function test_operator_can_resolve_exception(): void
    {
        $exception = ShipmentException::create([
            'shipment_id'    => $this->shipment->id,
            'exception_type' => 'CUSTOMS_HOLD',
            'severity'       => 'LOW',
            'status'         => 'OPEN',
            'description'    => 'Pemeriksaan karantina fisik kontainer.',
            'detected_at'    => Carbon::now(),
            'reported_by'    => $this->operator->id,
        ]);

        $response = $this->actingAs($this->operator)->post(route('shipments.exceptions.resolve', $exception->id), [
            'resolution_notes' => 'Dokumen karantina telah disetujui petugas.',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('RESOLVED', $exception->fresh()->status);
    }
}
