<?php

namespace Database\Factories;

use App\Enums\InquiryCategory;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'category' => fake()->randomElement(InquiryCategory::cases()),
            'message' => fake()->paragraph(),
            'locale' => 'fr_CA',
        ];
    }

    /**
     * Indicate that the visitor asked for an account ("I would like to register").
     */
    public function wantsAccount(): static
    {
        return $this->state(fn (array $attributes) => [
            'wants_account' => true,
        ]);
    }

    /**
     * Indicate that an admin has opened the inquiry.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }

    /**
     * Indicate that an admin has replied to the inquiry.
     */
    public function responded(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
            'responded' => true,
            'responded_at' => now(),
            'response' => fake()->paragraph(),
        ]);
    }
}
