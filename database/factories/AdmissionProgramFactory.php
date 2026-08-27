<?php

namespace Database\Factories;

use App\Models\AdmissionProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdmissionProgram>
 */
class AdmissionProgramFactory extends Factory
{
    protected $model = AdmissionProgram::class;

    public function definition(): array
    {
        $title = 'Penerimaan Mahasiswa / Siswa Baru TP 2026/2027';
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'academic_year' => '2026/2027',
            'description' => fake()->paragraphs(3, true),
            'hero_image_path' => null,
            'status' => 'open',
            'opens_at' => now()->subDays(10),
            'closes_at' => now()->addMonths(2),
            'registration_url' => 'https://pmb.eduvista.test',
            'brochure_document_id' => null,
            'contact_name' => fake()->name(),
            'contact_phone' => fake()->phoneNumber(),
            'contact_email' => fake()->safeEmail(),
        ];
    }
}
