<?php

namespace App\Http\Requests;

use App\Enums\RegistrationStatus;
use App\Enums\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:120'],
            'team' => ['sometimes', 'required', Rule::enum(Team::class)],
            'status' => ['sometimes', 'required', Rule::enum(RegistrationStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do jogador.',
            'name.min' => 'O nome do jogador deve ter pelo menos 2 caracteres.',
            'name.max' => 'O nome do jogador deve ter no máximo 120 caracteres.',
            'team.required' => 'Selecione o time do jogador.',
            'team.enum' => 'Selecione um time válido.',
            'status.required' => 'Selecione a situação do jogador.',
            'status.enum' => 'Selecione uma situação válida.',
        ];
    }
}
