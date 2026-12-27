<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            'judul' => $this->faker->unique()->randomElement(['Visi dan Misi', 'Sambutan Direktur', 'Sejarah Pascasarjana']),
            'konten' => $this->faker->paragraphs(3, true),
            'foto' => null,
            'penulis' => $this->faker->name(),
            'jabatan' => 'Direktur Sekolah Pascasarjana URI',
            'is_published' => true,
        ];
    }
}
