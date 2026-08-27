<?php

namespace Database\Factories;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Institution>
 */
class InstitutionFactory extends Factory
{
    protected $model = Institution::class;

    public function definition(): array
    {
        $name = fake()->unique()->company() . ' School';
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'code' => strtoupper(fake()->unique()->lexify('EDU-???')),
            'type' => fake()->randomElement(['TK', 'SD', 'SMP', 'SMA', 'SMK']),
            'short_description' => fake()->paragraph(1),
            'description' => fake()->paragraphs(3, true),
            'logo_path' => null,
            'cover_path' => null,
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'website_url' => fake()->url(),
            'principal_name' => fake()->name(),
            'student_count' => fake()->numberBetween(100, 1500),
            'teacher_count' => fake()->numberBetween(15, 80),
            'staff_count' => fake()->numberBetween(5, 30),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
