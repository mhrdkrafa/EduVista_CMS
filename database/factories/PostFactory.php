<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Institution;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = fake()->sentence(6);
        return [
            'institution_id' => null,
            'category_id' => Category::factory(),
            'author_id' => User::factory(),
            'type' => fake()->randomElement(['news', 'article', 'announcement']),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'excerpt' => fake()->paragraph(),
            'body' => '<p>' . implode('</p><p>', fake()->paragraphs(4)) . '</p>',
            'featured_image_path' => null,
            'status' => 'published',
            'published_at' => now(),
            'is_featured' => fake()->boolean(20),
            'seo_title' => $title,
            'seo_description' => fake()->sentence(12),
        ];
    }
}
