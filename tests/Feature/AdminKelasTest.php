<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminKelasTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_kelas()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.data_kelas.store'), [
            'kelas' => 'X IPA 1',
            'nip' => '12345678',
            'nama_walikelas' => 'Pak Joko',
            'jumlah_siswa' => 30,
        ]);

        $response->assertRedirect(route('admin.data_kelas.index'));
        $this->assertDatabaseHas('kelas', ['nama_walikelas' => 'Pak Joko']);
    }

    public function test_admin_can_edit_kelas()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.data_kelas.update', $kelas->id), [
            'kelas' => 'XI IPA 1',
            'nip' => $kelas->nip,
            'nama_walikelas' => 'Pak Anton',
            'jumlah_siswa' => 35,
        ]);

        $response->assertRedirect(route('admin.data_kelas.index'));
        $this->assertDatabaseHas('kelas', ['nama_walikelas' => 'Pak Anton']);
    }

    public function test_admin_can_delete_kelas()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.data_kelas.destroy', $kelas->id));

        $response->assertRedirect(route('admin.data_kelas.index'));
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }
}
