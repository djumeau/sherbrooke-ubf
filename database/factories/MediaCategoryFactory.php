<?php

namespace Database\Factories;

use App\Models\MediaCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MediaCategory>
 */
class MediaCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title_en' => fake()->unique()->words(2, true),
            'title_fr' => fake()->unique()->words(2, true),
        ];
    }
}
