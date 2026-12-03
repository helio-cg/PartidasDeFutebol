<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationTeamRequest;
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

    public function update(RegistrationTeamRequest $request, Registration $registration): RedirectResponse
    {
        $registration->update(['team' => $request->validated('team')]);

        return back()->with('status', 'Time do jogador atualizado.');
    }
}
