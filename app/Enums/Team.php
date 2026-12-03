<?php

namespace App\Enums;

use App\Models\FootballMatch;

enum Team: string
{
    case Home = 'home';
    case Away = 'away';

    public function label(FootballMatch $match): string
    {
        return $this === self::Home ? $match->home_team : $match->away_team;
    }

    public function opposite(): self
    {
        return $this === self::Home ? self::Away : self::Home;
    }

    /**
     * @return array<string, string>
     */
    public static function options(FootballMatch $match): array
    {
        return [
            self::Home->value => $match->home_team,
            self::Away->value => $match->away_team,
        ];
    }
}
