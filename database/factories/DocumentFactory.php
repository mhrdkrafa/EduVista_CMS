<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        $title = fake()->sentence(3);
        return [
            'institution_id' => null,
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'description' => fake()->sentence(),
            'file_path' => 'documents/sample.pdf',
            'file_name' => 'sample-document.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(50000, 5000000),
            'version' => '1.0',
            'published_at' => now(),
            'is_public' => true,
            'sort_order' => 0,
        ];
    }
}
