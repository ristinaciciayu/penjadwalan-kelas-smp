<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Jadwal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_factory_creates_user()
    {
        $user = User::factory()->create();
        $this->assertDatabaseHas('users', ['email' => $user->email]);
    }

    public function test_guru_factory_creates_guru()
    {
        $guru = Guru::factory()->create();
        $this->assertDatabaseHas('gurus', ['nama' => $guru->nama]);
    }

    public function test_kelas_factory_creates_kelas()
    {
        $kelas = Kelas::factory()->create();
        $this->assertDatabaseHas('kelas', ['id' => $kelas->id]);
    }

    public function test_mapel_factory_creates_mapel()
    {
        $mapel = Mapel::factory()->create();
        $this->assertDatabaseHas('mapels', ['id' => $mapel->id]);
    }

    public function test_jadwal_factory_creates_jadwal()
    {
        $jadwal = Jadwal::factory()->create();
        $this->assertDatabaseHas('jadwal', ['id' => $jadwal->id]);
    }
}
