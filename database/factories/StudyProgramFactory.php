<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        $nama = $this->faker->unique()->randomElement([
            'Magister Ilmu Lingkungan',
            'Magister Kebijakan Publik',
            'Magister Sains Data Terapan',
            'Magister Kajian Ketahanan Nasional',
            'Doktor Studi Pembangunan Berkelanjutan',
            'Doktor Ilmu Lingkungan',
            'Doktor Kebijakan Publik',
        ]);
        $jenjang = str_starts_with($nama, 'Doktor') ? 'S3' : 'S2';

        return [
            'slug' => Str::slug($nama),
            'nama' => $nama,
            'jenjang' => $jenjang,
            'gelar' => $jenjang === 'S2' ? 'M.Si.' : 'Dr.',
            'lama_studi' => $jenjang === 'S2' ? 4 : 6,
            'sks' => $jenjang === 'S2' ? 40 : 48,
            'akreditasi' => $this->faker->randomElement(['Unggul', 'Baik Sekali']),
            'koordinator' => $this->faker->name(),
            'deskripsi' => $this->faker->paragraph(),
            'persyaratan' => ['Sarjana (S1) terakreditasi', 'IPK minimal 3,00'],
            'konsentrasi' => ['Kebijakan Publik', 'Pembangunan Berkelanjutan'],
            'prospek' => ['Peneliti', 'Analis kebijakan'],
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
