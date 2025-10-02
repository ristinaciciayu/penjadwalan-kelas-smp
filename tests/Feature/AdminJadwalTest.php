<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use App\Models\Jadwal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminJadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_jadwal()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();
        $mapel = Mapel::factory()->create();
        $guru  = Guru::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.kelola_jadwal.store'), [
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
            'guru_id'  => $guru->id,
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
            'semester' => 'Ganjil',
        ]);

        $response->assertRedirect(route('admin.kelola_jadwal.index'));
        $this->assertDatabaseHas('jadwal', [
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
            'guru_id'  => $guru->id,
        ]);
    }

    public function test_admin_cannot_create_bentrok_jadwal()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();
        $mapel = Mapel::factory()->create();
        $guru  = Guru::factory()->create();

        // Jadwal existing: 08:00 - 09:00
        Jadwal::factory()->create([
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
            'guru_id'  => $guru->id,
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
            'semester' => 'Ganjil',
        ]);

        // Tambah bentrok: 08:30 - 09:30
        $response = $this->actingAs($admin)->post(route('admin.kelola_jadwal.store'), [
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
            'guru_id'  => $guru->id,
            'hari' => 'Senin',
            'waktu_mulai' => '08:30',
            'waktu_selesai' => '09:30',
            'semester' => 'Ganjil',
        ]);

        $response->assertSessionHasErrors(); 
        $this->assertDatabaseCount('jadwal', 1); // tetap 1 jadwal
    }

    public function test_admin_can_delete_jadwal()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $jadwal = Jadwal::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.kelola_jadwal.destroy', $jadwal->id));

        $response->assertRedirect(route('admin.kelola_jadwal.index'));
        $this->assertDatabaseMissing('jadwal', ['id' => $jadwal->id]);
    }
}
