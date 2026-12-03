<?php

namespace App\Models;

use App\Enums\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class FootballMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'home_team',
        'away_team',
        'starts_at',
        'location',
        'registration_fee',
        'is_open',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'registration_fee' => 'decimal:2',
            'is_open' => 'boolean',
            'is_current' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (FootballMatch $match): void {
            $match->public_id ??= (string) Str::ulid();
        });
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'match_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'match_id');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_open', true);
    }

    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    public function teamName(Team|string $team): string
    {
        $team = $team instanceof Team ? $team : Team::from($team);

        return $team->label($this);
    }

    public function publicUrl(): string
    {
        return route('public.matches.show', $this->public_id);
    }
}
