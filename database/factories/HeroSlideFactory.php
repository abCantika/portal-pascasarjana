<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;

    public function definition(): array
    {
        return [
            'eyebrow' => 'SEKOLAH PASCASARJANA • UNIVERSITAS REPUBLIK INDONESIA',
            'judul' => $this->faker->sentence(6),
            'deskripsi' => $this->faker->paragraph(),
            'gambar' => 'hero-academic.svg',
            'tautan' => null,
            'urutan' => $this->faker->numberBetween(1, 10),
            'is_published' => true,
        ];
    }
}
