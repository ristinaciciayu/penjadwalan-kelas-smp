<?php

namespace Database\Factories;

use App\Models\Mapel;
use Illuminate\Database\Eloquent\Factories\Factory;

class MapelFactory extends Factory
{
    protected $model = Mapel::class;

    public function definition()
    {
        return [
            'kode_mapel' => strtoupper($this->faker->bothify('MP??##')),
            'nama_mapel' => $this->faker->randomElement(['Matematika','Bahasa Indonesia','Fisika','Biologi']),
            'keterangan' => $this->faker->sentence(6),
            'semester' => $this->faker->randomElement(['Ganjil','Genap']),
            'tahun_ajaran' => $this->faker->randomElement(['2023/2024','2024/2025']),
        ];
    }
}
