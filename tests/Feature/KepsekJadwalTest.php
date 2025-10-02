<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Jadwal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KepsekJadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_kepsek_can_view_all_jadwal()
    {
        $kepsek = User::factory()->create(['role' => 'kepsek']);
        Jadwal::factory()->count(3)->create();

        $response = $this->actingAs($kepsek)->get(route('kepsek.kelola_jadwal.index'));

        $response->assertStatus(200);
        $response->assertViewHas('jadwals'); 
    }

    public function test_kepsek_can_cetak_pdf()
    {
        $kepsek = User::factory()->create(['role' => 'kepsek']);
        Jadwal::factory()->create();

        $response = $this->actingAs($kepsek)->get(route('kepsek.kelola_jadwal.cetakPdf'));

        $response->assertStatus(200);
    }
}
