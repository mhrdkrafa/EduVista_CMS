<?php

namespace Database\Factories;

use App\Models\AcademicCalendar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AcademicCalendar>
 */
class AcademicCalendarFactory extends Factory
{
    protected $model = AcademicCalendar::class;

    public function definition(): array
    {
        return [
            'institution_id' => null,
            'academic_year' => '2026/2027',
            'term' => fake()->randomElement(['Semester Ganjil', 'Semester Genap']),
            'title' => 'Kalender Akademik Tahun Ajaran 2026/2027',
            'description' => fake()->paragraph(),
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
            'file_path' => null,
            'is_active' => true,
        ];
    }
}
