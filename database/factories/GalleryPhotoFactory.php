<?php

namespace Database\Factories;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GalleryPhoto>
 */
class GalleryPhotoFactory extends Factory
{
    protected $model = GalleryPhoto::class;

    public function definition(): array
    {
        return [
            'album_id' => GalleryAlbum::factory(),
            'path' => 'photos/sample.jpg',
            'caption' => fake()->sentence(),
            'alt_text' => fake()->words(3, true),
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
