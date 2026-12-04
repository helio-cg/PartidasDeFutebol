<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'access_token',
        'public_key',
        'webhook_secret',
        'account_email',
        'last_error',
        'last_error_at',
        'is_active',
        'last_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'access_token' => 'encrypted',
            'public_key' => 'encrypted',
            'webhook_secret' => 'encrypted',
            'is_active' => 'boolean',
            'last_verified_at' => 'datetime',
            'last_error_at' => 'datetime',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::create([]);
    }

    public function hasAccessToken(): bool
    {
        return filled($this->access_token);
    }

    public function isConfigured(): bool
    {
        return $this->hasAccessToken();
    }

    public function maskedAccessToken(): ?string
    {
        if (! $this->hasAccessToken()) {
            return null;
        }

        $token = (string) $this->access_token;

        if (strlen($token) <= 10) {
            return str_repeat('•', strlen($token));
        }

        return substr($token, 0, 4).str_repeat('•', 10).substr($token, -4);
    }

    public function environment(): ?string
    {
        return match (true) {
            str_starts_with((string) $this->access_token, 'TEST-') => 'Teste',
            str_starts_with((string) $this->access_token, 'APP_USR-') => 'Produção',
            $this->hasAccessToken() => 'Não identificado',
            default => null,
        };
    }
}
