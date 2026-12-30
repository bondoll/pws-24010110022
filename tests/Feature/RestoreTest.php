<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestoreTest extends TestCase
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

    public function test_operator_dan_user_dilarang_restore_city(): void
    {
        $city = $this->createCity();
        $city->delete();

        $operator = User::factory()->create(['role' => 'operator']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($operator, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertForbidden();

        $this->actingAs($user, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertForbidden();
    }

    public function test_admin_bisa_restore_city_yang_sudah_dihapus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $city = $this->createCity();
        $city->delete();

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();

        $this->assertDatabaseHas('cities', [
            'id' => $city->id,
            'deleted_at' => null,
        ]);
    }

    public function test_restore_city_mengembalikan_404_jika_tidak_ada_dan_409_jika_masih_aktif(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $city = $this->createCity();

        $this->actingAs($admin, 'api')
            ->postJson('/api/cities/999999/restore')
            ->assertStatus(404);

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(409);
    }
}