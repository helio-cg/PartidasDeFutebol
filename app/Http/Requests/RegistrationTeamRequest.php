<?php

namespace App\Http\Requests;

use App\Enums\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'team' => ['required', Rule::enum(Team::class)],
        ];
    }
}
