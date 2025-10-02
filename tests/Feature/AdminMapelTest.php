<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mapel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMapelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_mapel()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.data_mapel.store'), [
            'kode_mapel' => 'MTK01',
            'nama_mapel' => 'Matematika',
            'keterangan' => 'Pelajaran Wajib',
            'semester' => 'Ganjil',
            'tahun_ajaran' => '2024/2025',
        ]);

        $response->assertRedirect(route('admin.data_mapel.index'));
        $this->assertDatabaseHas('mapels', ['nama_mapel' => 'Matematika']);
    }

    public function test_admin_can_edit_mapel()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mapel = Mapel::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.data_mapel.update', $mapel->id), [
            'kode_mapel' => 'BIO01',
            'nama_mapel' => 'Biologi',
            'keterangan' => 'Pelajaran IPA',
            'semester' => 'Genap',
            'tahun_ajaran' => '2024/2025',
        ]);

        $response->assertRedirect(route('admin.data_mapel.index'));
        $this->assertDatabaseHas('mapels', ['nama_mapel' => 'Biologi']);
    }

    public function test_admin_can_delete_mapel()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mapel = Mapel::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.data_mapel.destroy', $mapel->id));

        $response->assertRedirect(route('admin.data_mapel.index'));
        $this->assertDatabaseMissing('mapels', ['id' => $mapel->id]);
    }
}
