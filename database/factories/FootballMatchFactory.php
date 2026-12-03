<?php

namespace Database\Factories;

use App\Models\FootballMatch;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FootballMatch>
 */
class FootballMatchFactory extends Factory
{
    protected $model = FootballMatch::class;

    public function definition(): array
    {
        return [
            'public_id' => (string) Str::ulid(),
            'home_team' => fake()->city().' FC',
            'away_team' => fake()->city().' United',
            'starts_at' => fake()->dateTimeBetween('+1 day', '+2 weeks'),
            'location' => fake()->streetAddress(),
            'registration_fee' => fake()->randomElement([10, 15, 20, 25, 30]),
            'is_open' => true,
            'is_current' => false,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => ['is_open' => false]);
    }
}
