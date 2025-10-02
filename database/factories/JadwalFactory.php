<?php

namespace Database\Factories;

use App\Models\Jadwal;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;

class JadwalFactory extends Factory
{
    protected $model = Jadwal::class;

    public function definition()
    {
        $start = $this->faker->randomElement(['07:00','08:00','09:00','10:00']);
        $end = date('H:i', strtotime($start) + 3600); // +1 jam

        return [
            'kelas_id' => Kelas::factory(),
            'mapel_id' => Mapel::factory(),
            'guru_id'  => Guru::factory(),
            'hari' => $this->faker->randomElement(['Senin','Selasa','Rabu','Kamis','Jumat']),
            'waktu_mulai' => $start,
            'waktu_selesai' => $end,
            'semester' => $this->faker->randomElement(['Ganjil','Genap']),
        ];
    }
}
