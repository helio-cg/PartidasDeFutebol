<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Enums\Team;
use App\Models\FootballMatch;
use App\Models\Invoice;
use App\Models\Player;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MatchRegistrationService
{
    /**
     * Register a player in an open match and create the individual invoice.
     *
     * The invoice amount is copied from the match at registration time, so
     * later changes to the match fee never affect existing invoices.
     *
     * @param  array{name: string, team: string|Team}  $data
     *
     * @throws ValidationException
     */
    public function register(FootballMatch $match, array $data): Registration
    {
        $team = $data['team'] instanceof Team ? $data['team'] : Team::from($data['team']);
        $name = trim($data['name']);
        $email = filled($data['email'] ?? null) ? mb_strtolower(trim((string) $data['email'])) : null;

        return DB::transaction(function () use ($match, $name, $email, $team): Registration {
            /** @var FootballMatch $locked */
            $locked = FootballMatch::query()
                ->whereKey($match->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->is_open) {
                throw ValidationException::withMessages([
                    'registration' => 'As inscrições para esta partida estão encerradas.',
                ]);
            }

            $player = Player::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();

            if ($player) {
                if ($email && blank($player->email)) {
                    $player->update(['email' => $email]);
                }
            } else {
                $player = Player::create(['name' => $name, 'email' => $email]);
            }

            $alreadyRegistered = Registration::query()
                ->where('match_id', $locked->getKey())
                ->where('player_id', $player->getKey())
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'name' => 'Este jogador já está inscrito nesta partida.',
                ]);
            }

            $registration = Registration::create([
                'match_id' => $locked->getKey(),
                'player_id' => $player->getKey(),
                'team' => $team,
            ]);

            Invoice::create([
                'registration_id' => $registration->getKey(),
                'match_id' => $locked->getKey(),
                'player_id' => $player->getKey(),
                'amount' => $locked->registration_fee,
                'status' => InvoiceStatus::Pending,
            ]);

            return $registration;
        });
    }
}
