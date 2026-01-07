<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TempatFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Sesuaikan nama kolom ini dengan database kamu!
            'namaTempat' => $this->faker->company(),
            'lokasi' => $this->faker->address(),
            'deskripsi' => $this->faker->sentence(),
            'tipe' => $this->faker->randomElement(['Indoor', 'Outdoor', 'Keduanya']),
            'aktivitas' => $this->faker->randomElement(['Nugas', 'Meeting', 'Santai']),
            'kapasitas' => $this->faker->numberBetween(10, 100),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}