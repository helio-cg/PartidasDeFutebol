<?php

namespace App\Http\Controllers;

use App\Enums\InvoiceStatus;
use App\Enums\Team;
use App\Http\Requests\PublicRegistrationRequest;
use App\Models\FootballMatch;
use App\Services\MatchRegistrationService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicMatchController extends Controller
{
    public function index(PaymentService $payments): View
    {
        $match = FootballMatch::query()->current()->first()
            ?? FootballMatch::query()->open()->orderBy('starts_at')->first()
            ?? FootballMatch::query()->orderByDesc('created_at')->first();

        if (! $match) {
            return view('public.empty');
        }

        return $this->renderMatch($match, $payments);
    }

    public function show(FootballMatch $partida, PaymentService $payments): View
    {
        return $this->renderMatch($partida, $payments);
    }

    private function renderMatch(FootballMatch $partida, PaymentService $payments): View
    {
        $registrations = $partida->registrations()
            ->with(['player', 'invoice'])
            ->orderBy('created_at')
            ->get();

        return view('public.matches.show', [
            'match' => $partida,
            'teamOptions' => Team::options($partida),
            'homePlayers' => $registrations->where('team', Team::Home),
            'awayPlayers' => $registrations->where('team', Team::Away),
            'paymentsAvailable' => $payments->available(),
            'paidTotal' => $partida->invoices()->where('status', InvoiceStatus::Paid)->sum('amount'),
        ]);
    }

    public function store(
        PublicRegistrationRequest $request,
        FootballMatch $partida,
        MatchRegistrationService $registrationService,
    ): RedirectResponse {
        $registration = $registrationService->register($partida, $request->validated());
        $registration->load(['player', 'invoice']);

        return redirect()
            ->route('public.matches.show', $partida->public_id)
            ->with('registration_success', [
                'name' => $registration->player->name,
                'team' => $registration->team->label($partida),
                'team_value' => $registration->team->value,
                'amount' => $registration->invoice->amount,
                'invoice_id' => $registration->invoice->id,
            ]);
    }
}
