<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class LocationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed initial data
        $this->artisan('db:seed');
    }

    /**
     * TEST 1: Pengguna terautentikasi dapat melihat daftar pelabuhan
     */
    public function test_authenticated_user_can_view_locations_index(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $response = $this->actingAs($admin)->get('/locations');

        $response->assertStatus(200);
        $response->assertSee('Jaringan Pelabuhan');
        $response->assertSee('Tanjung Priok');
    }

    /**
     * TEST 2: Admin dapat mendaftarkan pelabuhan baru dengan koordinat Leaflet
     */
    public function test_admin_can_create_new_location(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $payload = [
            'name'      => 'Pelabuhan Merak International',
            'code'      => 'IDMRK',
            'type'      => 'port',
            'city'      => 'Cilegon',
            'country'   => 'Indonesia',
            'latitude'  => -5.9324,
            'longitude' => 105.9981,
            'is_active' => '1',
        ];

        $response = $this->actingAs($admin)->post('/locations', $payload);

        $response->assertRedirect('/locations');
        $this->assertDatabaseHas('locations', [
            'name' => 'Pelabuhan Merak International',
            'code' => 'IDMRK',
        ]);
    }

    /**
     * TEST 3: Customer tidak boleh mengakses form tambah pelabuhan (403 Forbidden)
     */
    public function test_customer_cannot_access_location_create_page(): void
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->first();

        $response = $this->actingAs($customer)->get('/locations/create');

        $response->assertStatus(403);
    }

    /**
     * TEST 4: Pelabuhan yang sudah memiliki kargo aktif tidak boleh dihapus
     */
    public function test_location_with_shipments_cannot_be_deleted(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $priok = Location::where('code', 'IDTPP')->first();

        $response = $this->actingAs($admin)->delete("/locations/{$priok->id}");

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('locations', ['id' => $priok->id]);
    }

    /**
     * TEST 5: Public API dapat mengambil daftar pelabuhan (Slide 12: GET /api/locations)
     */
    public function test_public_api_can_fetch_locations_list(): void
    {
        $response = $this->getJson('/api/locations');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => ['id', 'name', 'code', 'type', 'city', 'country', 'latitude', 'longitude'],
            ],
        ]);
    }

    /**
     * TEST 6: API pendaftaran pelabuhan wajib token Sanctum (Slide 12: POST /api/locations)
     */
    public function test_api_location_creation_requires_sanctum_auth(): void
    {
        $response = $this->postJson('/api/locations', [
            'name'      => 'Unauthorized Port',
            'code'      => 'UNAUTH',
            'type'      => 'port',
            'city'      => 'Nowhere',
            'country'   => 'None',
            'latitude'  => 0,
            'longitude' => 0,
        ]);

        $response->assertStatus(401);
    }

    /**
     * TEST 7: API pendaftaran pelabuhan berhasil dengan Sanctum token Admin
     */
    public function test_api_location_creation_succeeds_with_sanctum_auth(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/locations', [
            'name'      => 'Port of Yokohama',
            'code'      => 'JPYOK',
            'type'      => 'port',
            'city'      => 'Yokohama',
            'country'   => 'Japan',
            'latitude'  => 35.4437,
            'longitude' => 139.6380,
            'is_active' => true,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('locations', [
            'code' => 'JPYOK',
            'city' => 'Yokohama',
        ]);
    }
}
