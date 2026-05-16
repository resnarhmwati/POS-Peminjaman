<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class BarangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_barang' => $this->faker->randomElement([
                'Proyektor',
                'Laptop',
                'Kabel HDMI',
                'Speaker',
                'Printer',
                'Monitor'
            ]),
            'jumlah' => $this-faker->numberBetween(1, 20),
            'kondisi' => $this->faker->randomElement(['Baik', 'Rusak ringan']),
            'lokasi' => $this->faker->randomElement([
                'Gudang',
                'Lab Komputer',
                'Ruang TU',
                'Ruang Multimedia'
            ]),
            'kategori_id' => $this->faker->numberBetween(1, 3)
        ];
    }
}
