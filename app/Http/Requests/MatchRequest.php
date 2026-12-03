<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'home_team' => ['required', 'string', 'max:120', 'different:away_team'],
            'away_team' => ['required', 'string', 'max:120', 'different:home_team'],
            'starts_at' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'registration_fee' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'is_open' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'home_team.different' => 'O nome dos times deve ser diferente.',
            'away_team.different' => 'O nome dos times deve ser diferente.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_open' => $this->boolean('is_open'),
        ]);
    }
}
