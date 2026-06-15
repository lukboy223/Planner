<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Group>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_id' => User::factory(),
            'name' => fake()->randomElement(['Family', 'Soccer Team', 'Book Club', 'Roommates', 'Project Phoenix']).' '.fake()->word(),
            'color' => fake()->randomElement(['#3b82f6', '#ef4444', '#22c55e', '#a855f7', '#f59e0b', '#ec4899']),
            'invite_token' => Str::random(32),
        ];
    }
}
