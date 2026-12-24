<?php

namespace Database\Factories;

use App\Enums\MediaType;
use App\Models\MediaCategory;
use App\Models\MediaItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MediaItem>
 */
class MediaItemFactory extends Factory
{
    /**
     * Define the model's default state. The files themselves are not created.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'media/'.fake()->uuid();

        return [
            'media_category_id' => MediaCategory::factory(),
            'type' => MediaType::Photo,
            'path' => "{$name}.webp",
            'thumbnail_path' => "{$name}-thumbnail.webp",
            'width' => 1600,
            'height' => 1200,
            'alt_en' => fake()->unique()->sentence(),
            'alt_fr' => fake()->unique()->sentence(),
            'credit' => fake()->name(),
        ];
    }

    /**
     * Indicate that the element is an SVG illustration.
     */
    public function illustration(): static
    {
        return $this->state(function (array $attributes): array {
            $path = 'media/'.fake()->uuid().'.svg';

            return ['type' => MediaType::Illustration, 'path' => $path, 'thumbnail_path' => $path, 'width' => null, 'height' => null];
        });
    }

    /**
     * Indicate that the element is a video on YouTube.
     */
    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MediaType::Video,
            'video_url' => 'https://www.youtube.com/watch?v=example',
        ]);
    }

    /**
     * Indicate that the element is a document, with a PDF in each language.
     */
    public function document(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MediaType::Document,
            'document_path_en' => 'media/'.fake()->uuid().'.pdf',
            'document_path_fr' => 'media/'.fake()->uuid().'.pdf',
        ]);
    }

    /**
     * Indicate that the element was chosen for the homepage.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured_at' => now(),
        ]);
    }
}
