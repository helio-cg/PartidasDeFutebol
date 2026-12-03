<?php

namespace Database\Factories;

use App\Enums\Team;
use App\Models\FootballMatch;
use App\Models\Player;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        return [
            'match_id' => FootballMatch::factory(),
            'player_id' => Player::factory(),
            'team' => fake()->randomElement([Team::Home, Team::Away]),
        ];
    }
}
