<?php

namespace Database\Factories;

use App\Enums\MediaPermission;
use App\Models\MediaItem;
use App\Models\MediaPerson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MediaPerson>
 */
class MediaPersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'media_item_id' => MediaItem::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'locale' => 'fr_CA',
        ];
    }

    /**
     * Indicate that the person allows public use.
     */
    public function granted(): static
    {
        return $this->state(fn (array $attributes) => [
            'permission' => MediaPermission::Granted,
            'answered_at' => now(),
        ]);
    }

    /**
     * Indicate that the person refuses public use.
     */
    public function refused(): static
    {
        return $this->state(fn (array $attributes) => [
            'permission' => MediaPermission::Refused,
            'answered_at' => now(),
        ]);
    }
}
