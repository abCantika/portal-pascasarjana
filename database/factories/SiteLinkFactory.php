<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    protected $model = SiteLink::class;

    public function definition(): array
    {
        return [
            'label' => $this->faker->words(2, true),
            'url' => $this->faker->url(),
            'kategori' => $this->faker->randomElement(['footer', 'mitra', 'media-sosial']),
            'ikon' => null,
            'urutan' => $this->faker->numberBetween(1, 20),
            'is_published' => true,
        ];
    }
}
