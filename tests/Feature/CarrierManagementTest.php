<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Carrier;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CarrierManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed reference data
        $this->artisan('db:seed');
    }

    public function test_authenticated_user_can_view_carriers_index(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $response = $this->actingAs($admin)->get('/carriers');

        $response->assertStatus(200);
        $response->assertSee('Kelola Armada');
        $response->assertSee('Maersk Line');
    }

    public function test_admin_can_create_new_carrier(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $payload = [
            'name'          => 'PT Pelni Logistik Indonesia',
            'code'          => 'PLNI',
            'contact_email' => 'ops@pelni.co.id',
            'website'       => 'https://www.pelni.co.id',
            'is_active'     => '1',
        ];

        $response = $this->actingAs($admin)->post('/carriers', $payload);

        $response->assertRedirect('/carriers');
        $this->assertDatabaseHas('carriers', [
            'name' => 'PT Pelni Logistik Indonesia',
            'code' => 'PLNI',
        ]);
    }

    public function test_customer_cannot_access_carrier_create_page(): void
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->first();

        $response = $this->actingAs($customer)->get('/carriers/create');

        $response->assertStatus(403);
    }

    public function test_public_api_can_fetch_carriers_list(): void
    {
        $response = $this->getJson('/api/carriers');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => ['id', 'name', 'code', 'is_active'],
            ],
        ]);
    }

    public function test_api_carrier_creation_requires_sanctum_auth(): void
    {
        $response = $this->postJson('/api/carriers', [
            'name' => 'Unauthorized Carrier',
            'code' => 'UNAUTH',
        ]);

        $response->assertStatus(401);
    }
}
