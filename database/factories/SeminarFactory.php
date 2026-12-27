<?php

namespace Database\Factories;

use App\Models\Seminar;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seminar>
 */
class SeminarFactory extends Factory
{
    protected $model = Seminar::class;

    public function definition(): array
    {
        return [
            'study_program_id' => StudyProgram::factory(),
            'judul' => $this->faker->sentence(6),
            'jenis' => $this->faker->randomElement(config('portal.jenis_seminar')),
            'pemateri' => $this->faker->name(),
            'moderator' => $this->faker->name(),
            'waktu' => $this->faker->dateTimeBetween('now', '+3 months'),
            'lokasi' => 'Auditorium Gedung Pascasarjana Lt. 3',
            'tautan_daring' => $this->faker->optional()->url(),
            'deskripsi' => $this->faker->paragraph(),
            'abstrak' => $this->faker->optional()->paragraph(),
            'penguji' => [['peran' => 'Pembimbing', 'nama' => $this->faker->name()]],
            'status' => 'terjadwal',
            'is_published' => true,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'status' => 'selesai',
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
