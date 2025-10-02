<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Guru;
use App\Models\Jadwal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruJadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_view_own_jadwal()
    {
        $user = User::factory()->create(['role' => 'guru', 'name' => 'Pak Budi']);
        $guru = Guru::factory()->create(['nama' => 'Pak Budi']);

        Jadwal::factory()->create([
            'guru_id' => $guru->id,
            'hari' => 'Senin',
        ]);

        $response = $this->actingAs($user)->get(route('guru.kelola_jadwal.index'));

        $response->assertStatus(200);
        $response->assertViewHas('jadwalSaya'); 
    }

    public function test_guru_can_cetak_pdf()
    {
        $user = User::factory()->create(['role' => 'guru', 'name' => 'Pak Budi']);
        $guru = Guru::factory()->create(['nama' => 'Pak Budi']);
        Jadwal::factory()->create(['guru_id' => $guru->id]);

        $response = $this->actingAs($user)->get(route('guru.kelola_jadwal.cetakPdf', ['type' => 'saya']));

        $response->assertStatus(200); 
    }
}
