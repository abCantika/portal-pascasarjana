<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->unique()->sentence(3),
            'ikon' => $this->faker->randomElement(['library', 'biotech', 'podium', 'groups', 'check', 'link']),
            'deskripsi' => $this->faker->paragraph(),
            'rincian' => [$this->faker->sentence(4), $this->faker->sentence(4)],
            'urutan' => $this->faker->numberBetween(1, 20),
            'is_published' => true,
        ];
    }
}
