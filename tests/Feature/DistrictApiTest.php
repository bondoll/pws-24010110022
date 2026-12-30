<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistrictApiTest extends TestCase
{
    use RefreshDatabase;

    private function createCity(): City
    {
        $province = Province::create([
            'code' => '52',
            'name' => 'Nusa Tenggara Barat',
        ]);

        return City::create([
            'province_id' => $province->id,
            'code' => '5201',
            'name' => 'Kota Mataram',
        ]);
    }

    public function test_guest_tidak_bisa_mengakses_endpoint_districts(): void
    {
        $this->getJson('/api/districts')->assertUnauthorized();
        $this->postJson('/api/districts', [])->assertUnauthorized();
    }

    public function test_user_hanya_read_only_pada_district(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $city = $this->createCity();
        $district = District::create([
            'city_id' => $city->id,
            'code' => '520101',
            'name' => 'Kecamatan Awal',
        ]);

        $this->actingAs($user, 'api')
            ->getJson('/api/districts')
            ->assertOk();

        $this->actingAs($user, 'api')
            ->getJson("/api/cities/{$city->id}/districts")
            ->assertOk();

        $this->actingAs($user, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '520102',
                'name' => 'Kecamatan User',
            ])
            ->assertForbidden();

        $this->actingAs($user, 'api')
            ->deleteJson("/api/districts/{$district->id}")
            ->assertForbidden();
    }

    public function test_operator_bisa_tambah_ubah_dan_hapus_district(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $city = $this->createCity();

        $createResponse = $this->actingAs($operator, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '520103',
                'name' => 'Kecamatan Baru',
            ]);

        $createResponse->assertStatus(201);
        $districtId = $createResponse->json('data.id');

        $this->actingAs($operator, 'api')
            ->putJson("/api/districts/{$districtId}", [
                'city_id' => $city->id,
                'code' => '520103',
                'name' => 'Kecamatan Updated',
            ])
            ->assertOk();

        $this->actingAs($operator, 'api')
            ->deleteJson("/api/districts/{$districtId}")
            ->assertSuccessful();

        $this->assertSoftDeleted('districts', ['id' => $districtId]);
    }
}