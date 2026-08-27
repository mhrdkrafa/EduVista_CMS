<?php

namespace Database\Factories;

use App\Models\HomepageSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HomepageSlide>
 */
class HomepageSlideFactory extends Factory
{
    protected $model = HomepageSlide::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'subtitle' => fake()->paragraph(1),
            'image_path' => 'slides/sample-hero.jpg',
            'button_label' => 'Daftar Sekarang',
            'button_url' => '/admissions',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 5),
            'starts_at' => null,
            'ends_at' => null,
        ];
    }
}
