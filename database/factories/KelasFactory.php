<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition()
    {
        return [
            'kelas' => $this->faker->randomElement(['X IPA 1','X IPA 2','XI IPA 1']),
            'nip' => $this->faker->numerify('########'),
            'nama_walikelas' => $this->faker->name,
            'jumlah_siswa' => $this->faker->numberBetween(20,40),
        ];
    }
}
