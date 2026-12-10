<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationUpdateRequest;
use App\Models\FootballMatch;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = Registration::query()
            ->with(['player', 'match', 'invoice'])
            ->when($request->integer('match_id'), fn ($query, $matchId) => $query->where('match_id', $matchId))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'filterMatchId' => $request->integer('match_id') ?: null,
            'matches' => FootballMatch::query()->orderByDesc('starts_at')->get(),
        ]);
    }

    public function show(Registration $registration): View
    {
        $registration->load(['player', 'match', 'invoice']);

        return view('admin.registrations.show', compact('registration'));
    }

    public function update(RegistrationUpdateRequest $request, Registration $registration): RedirectResponse
    {
        $data = $request->validated();

        if (array_key_exists('name', $data)) {
            $registration->player->update(['name' => $data['name']]);
        }

        $registrationData = array_intersect_key($data, array_flip(['team', 'status']));

        if ($registrationData !== []) {
            $registration->update($registrationData);
        }

        return back()->with('status', 'Dados do jogador atualizados.');
    }
}
