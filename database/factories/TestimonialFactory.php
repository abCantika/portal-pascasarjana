<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'jabatan' => $this->faker->jobTitle(),
            'kutipan' => $this->faker->paragraph(),
            'foto' => null,
            'urutan' => $this->faker->numberBetween(1, 10),
            'is_published' => true,
        ];
    }
}
