<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence(6),
            'kategori' => $this->faker->randomElement(['Riset & Inovasi', 'Akreditasi', 'Fasilitas', 'Kuliah Umum']),
            'tanggal' => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'ringkasan' => $this->faker->paragraph(),
            'gambar' => null,
            'isi' => [$this->faker->paragraph(), $this->faker->paragraph()],
            'is_pengumuman' => false,
            'is_published' => true,
        ];
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_pengumuman' => true,
            'kategori' => $this->faker->randomElement(['Penting', 'Beasiswa', 'Layanan']),
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
