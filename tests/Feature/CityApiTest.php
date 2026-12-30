<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityApiTest extends TestCase
{
    use RefreshDatabase;

    private function createProvince(string $code = '52', string $name = 'Nusa Tenggara Barat'): Province
    {
        return Province::create([
            'code' => $code,
            'name' => $name,
        ]);
    }

    private function createCity(Province $province, string $code = '5201', string $name = 'Kota Mataram'): City
    {
        return City::create([
            'province_id' => $province->id,
            'code' => $code,
            'name' => $name,
        ]);
    }

    public function test_guest_tidak_bisa_mengakses_endpoint_cities(): void
    {
        $this->getJson('/api/cities')->assertUnauthorized();
        $this->postJson('/api/cities', [])->assertUnauthorized();
    }

    public function test_user_bisa_melihat_daftar_dan_detail_city_tapi_dilarang_mengelola(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $province = $this->createProvince();
        $city = $this->createCity($province);

        $this->actingAs($user, 'api')
            ->getJson('/api/cities')
            ->assertOk();

        $this->actingAs($user, 'api')
            ->getJson("/api/cities/{$city->id}")
            ->assertOk();

        $this->actingAs($user, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '5202',
                'name' => 'Kota Baru',
            ])
            ->assertForbidden();

        $this->actingAs($user, 'api')
            ->putJson("/api/cities/{$city->id}", [
                'province_id' => $province->id,
                'code' => '5201',
                'name' => 'Kota Ubah',
            ])
            ->assertForbidden();

        $this->actingAs($user, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertForbidden();
    }

    public function test_operator_bisa_tambah_dan_ubah_city(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $province = $this->createProvince();

        $createResponse = $this->actingAs($operator, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '5203',
                'name' => 'Kota Operator',
            ]);

        $createResponse->assertStatus(201);
        $cityId = $createResponse->json('data.id');

        $this->actingAs($operator, 'api')
            ->putJson("/api/cities/{$cityId}", [
                'province_id' => $province->id,
                'code' => '5203',
                'name' => 'Kota Operator Updated',
            ])
            ->assertOk();

        $this->assertDatabaseHas('cities', [
            'id' => $cityId,
            'name' => 'Kota Operator Updated',
        ]);
    }

    public function test_hapus_city_yang_masih_memiliki_district_mengembalikan_409(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $province = $this->createProvince();
        $city = $this->createCity($province);

        District::create([
            'city_id' => $city->id,
            'code' => '520101',
            'name' => 'Kecamatan Uji',
        ]);

        $this->actingAs($admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertStatus(409);

        $this->assertDatabaseHas('cities', [
            'id' => $city->id,
            'deleted_at' => null,
        ]);
    }
}