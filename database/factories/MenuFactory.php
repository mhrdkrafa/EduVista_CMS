<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Menu>
 */
class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'name' => 'Main Navigation',
            'location' => fake()->unique()->randomElement(['primary', 'footer', 'topbar']),
            'is_active' => true,
        ];
    }
}
