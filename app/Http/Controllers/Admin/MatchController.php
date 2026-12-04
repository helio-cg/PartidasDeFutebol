<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatus;
use App\Enums\Team;
use App\Http\Controllers\Controller;
use App\Http\Requests\MatchRequest;
use App\Models\FootballMatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function index(): View
    {
        $matches = FootballMatch::query()
            ->withCount(['registrations', 'invoices'])
            ->orderByDesc('is_current')
            ->orderByDesc('starts_at')
            ->paginate(10);

        return view('admin.matches.index', compact('matches'));
    }

    public function create(): View
    {
        return view('admin.matches.create', [
            'match' => new FootballMatch([
                'starts_at' => now()->addDay()->setTime(19, 0),
                'is_open' => true,
            ]),
        ]);
    }

    public function store(MatchRequest $request): RedirectResponse
    {
        $match = DB::transaction(function () use ($request): FootballMatch {
            FootballMatch::query()->update(['is_current' => false]);

            return FootballMatch::create($request->validated() + ['is_current' => true]);
        });

        return redirect()
            ->route('admin.matches.show', $match)
            ->with('status', 'Partida cadastrada e publicada na página inicial.');
    }

    public function show(FootballMatch $footballMatch): View
    {
        $footballMatch->load([
            'registrations' => fn ($query) => $query->with(['player', 'invoice'])->orderBy('created_at'),
            'registrations.player',
            'registrations.invoice',
        ]);

        return view('admin.matches.show', [
            'match' => $footballMatch,
            'homeRegistrations' => $footballMatch->registrations->where('team', Team::Home),
            'awayRegistrations' => $footballMatch->registrations->where('team', Team::Away),
            'paidTotal' => $footballMatch->invoices()->where('status', InvoiceStatus::Paid)->sum('amount'),
        ]);
    }

    public function edit(FootballMatch $footballMatch): View
    {
        return view('admin.matches.edit', ['match' => $footballMatch]);
    }

    public function update(MatchRequest $request, FootballMatch $footballMatch): RedirectResponse
    {
        $footballMatch->update($request->validated());

        return redirect()
            ->route('admin.matches.show', $footballMatch)
            ->with('status', 'Partida atualizada com sucesso.');
    }

    public function destroy(FootballMatch $footballMatch): RedirectResponse
    {
        $wasCurrent = $footballMatch->is_current;

        $footballMatch->delete();

        if ($wasCurrent) {
            FootballMatch::query()->orderByDesc('created_at')->first()?->update(['is_current' => true]);
        }

        return redirect()
            ->route('admin.matches.index')
            ->with('status', 'Partida removida.');
    }

    public function setCurrent(FootballMatch $footballMatch): RedirectResponse
    {
        DB::transaction(function () use ($footballMatch): void {
            FootballMatch::query()->whereKeyNot($footballMatch->getKey())->update(['is_current' => false]);
            $footballMatch->update(['is_current' => true]);
        });

        return back()->with('status', 'Partida publicada na página inicial.');
    }

    public function toggle(FootballMatch $footballMatch): RedirectResponse
    {
        $footballMatch->update(['is_open' => ! $footballMatch->is_open]);

        return back()->with(
            'status',
            $footballMatch->is_open
                ? 'Inscrições reabertas.'
                : 'Inscrições encerradas.',
        );
    }
}
