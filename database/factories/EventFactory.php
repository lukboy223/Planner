<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('-15 days', '+15 days');
        $endsAt = (clone $startsAt)->modify('+'.fake()->numberBetween(1, 4).' hours');

        return [
            'group_id' => Group::factory(),
            'created_by' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'location' => fake()->optional()->city(),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'all_day' => false,
        ];
    }
}
