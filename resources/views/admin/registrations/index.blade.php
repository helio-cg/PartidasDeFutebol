@extends('layouts.admin')

@section('title', 'Jogadores inscritos')

@section('content')
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Jogadores inscritos</h1>
        <p class="mt-1 text-sm text-slate-500">Acompanhe as inscrições e o time escolhido por cada jogador.</p>
    </div>

    <form method="GET" action="{{ route('admin.registrations.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label for="match_id" class="block text-xs font-medium text-slate-500">Filtrar por partida</label>
            <select name="match_id" id="match_id" class="mt-1 w-72 max-w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                <option value="">Todas as partidas</option>
                @foreach ($matches as $match)
                    <option value="{{ $match->id }}" @selected($filterMatchId === $match->id)>
                        {{ $match->home_team }} x {{ $match->away_team }} — {{ $match->starts_at->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-xl bg-ink px-4 py-2 text-sm font-semibold text-white transition hover:bg-ink-soft">Filtrar</button>
        @if ($filterMatchId)
            <a href="{{ route('admin.registrations.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Limpar</a>
        @endif
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm">
        @if ($registrations->isEmpty())
            <p class="px-6 py-16 text-center text-sm text-slate-500">Nenhuma inscrição encontrada.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Jogador</th>
                            <th class="px-5 py-3">Partida</th>
                            <th class="px-5 py-3">Time</th>
                            <th class="px-5 py-3">Situação</th>
                            <th class="px-5 py-3">Invoice</th>
                            <th class="px-5 py-3">Inscrição</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($registrations as $registration)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 font-medium text-slate-900">{{ $registration->player->name }}</td>
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $registration->match->home_team }} <span class="text-slate-400">x</span> {{ $registration->match->away_team }}
                                    <p class="text-xs text-slate-400">{{ $registration->match->starts_at->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                        {{ $registration->team->label($registration->match) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $registration->status->badgeClasses() }}">
                                        {{ $registration->status->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($registration->invoice)
                                        <span class="font-medium text-slate-700"><x-money :value="$registration->invoice->amount" /></span>
                                        <span class="ml-1 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold ring-1 {{ $registration->invoice->status->badgeClasses() }}">{{ $registration->invoice->status->label() }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-400">{{ $registration->created_at->translatedFormat('d/m/Y H:i') }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.registrations.show', $registration) }}" class="font-semibold text-brand-700 hover:underline">Detalhes</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>
@endsection
