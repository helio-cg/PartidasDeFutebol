<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Enums\Team;
use App\Models\FootballMatch;
use App\Models\User;
use App\Services\MatchRegistrationService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@partidas.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ],
        );

        $matchService = app(MatchRegistrationService::class);

        $matchOne = FootballMatch::factory()->create([
            'home_team' => 'Flamengo',
            'away_team' => 'Vasco',
            'starts_at' => now()->addDays(2)->setTime(19, 0),
            'location' => 'Arena do Bairro — Campo 2',
            'registration_fee' => 25,
        ]);

        $matchTwo = FootballMatch::factory()->create([
            'home_team' => 'Palmeiras',
            'away_team' => 'Corinthians',
            'starts_at' => now()->addDays(5)->setTime(20, 0),
            'location' => 'Campo Society Central',
            'registration_fee' => 30,
        ]);

        FootballMatch::factory()->closed()->create([
            'home_team' => 'Santos',
            'away_team' => 'São Paulo',
            'starts_at' => now()->subDays(3)->setTime(18, 30),
            'location' => 'Campo da Vila',
            'registration_fee' => 20,
        ]);

        $registrations = [
            [$matchOne, 'Carlos Eduardo', Team::Home],
            [$matchOne, 'João Pedro', Team::Home],
            [$matchOne, 'Pedro Henrique', Team::Away],
            [$matchOne, 'Lucas Martins', Team::Away],
            [$matchTwo, 'Rafael Souza', Team::Home],
            [$matchTwo, 'Bruno Lima', Team::Away],
            [$matchTwo, 'Diego Alves', Team::Away],
        ];

        foreach ($registrations as [$match, $name, $team]) {
            $registration = $matchService->register($match, ['name' => $name, 'team' => $team]);

            if ($name === 'Carlos Eduardo') {
                $registration->invoice->update(['status' => InvoiceStatus::Paid]);
            }
        }
    }
}
