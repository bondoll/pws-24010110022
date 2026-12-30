<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_tidak_menulis_audit_log(): void
    {
        $this->captureLog('audit');

        Artisan::call('db:seed');

        $this->assertCount(0, $this->logLines('audit'));
    }

    public function test_update_delete_dan_restore_city_menulis_audit_log_sesuai_aturan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $province = Province::create([
            'code' => '52',
            'name' => 'Nusa Tenggara Barat',
        ]);
        $city = City::create([
            'province_id' => $province->id,
            'code' => '5201',
            'name' => 'Kota Awal',
        ]);

        $this->captureLog('audit');

        $this->actingAs($admin, 'api')
            ->putJson("/api/cities/{$city->id}", [
                'province_id' => $province->id,
                'code' => '5201',
                'name' => 'Kota Baru',
            ])
            ->assertOk();

        $this->actingAs($admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertSuccessful();

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();

        $entries = $this->logLines('audit');

        $updated = array_values(array_filter($entries, fn (array $r) => ($r['message'] ?? '') === 'city.updated'));
        $deleted = array_values(array_filter($entries, fn (array $r) => ($r['message'] ?? '') === 'city.deleted'));
        $restored = array_values(array_filter($entries, fn (array $r) => ($r['message'] ?? '') === 'city.restored'));

        $this->assertCount(1, $updated);
        $this->assertCount(1, $deleted);
        $this->assertCount(1, $restored);

        $this->assertSame($admin->id, $updated[0]['context']['user_id'] ?? null);
        $this->assertSame($city->id, $updated[0]['context']['id'] ?? null);
        $this->assertSame('Kota Awal', $updated[0]['context']['changes']['name']['old'] ?? null);
        $this->assertSame('Kota Baru', $updated[0]['context']['changes']['name']['new'] ?? null);

        foreach (['id', 'created_at', 'updated_at', 'deleted_at'] as $excluded) {
            $this->assertArrayNotHasKey($excluded, $updated[0]['context']['changes'] ?? []);
        }
    }
}