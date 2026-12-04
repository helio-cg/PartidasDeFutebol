@extends('layouts.admin')

@section('title', 'Invoices')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Invoices</h1>
            <p class="mt-1 text-sm text-slate-500">Cada jogador inscrito possui uma invoice individual.</p>
        </div>
        <div class="flex flex-wrap items-stretch gap-2">
            <div class="rounded-2xl bg-emerald-600 px-4 py-2.5 text-white shadow-sm shadow-emerald-600/20">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-emerald-100">Arrecadado</p>
                <p class="text-lg font-bold tracking-tight"><x-money :value="$paidTotal" /></p>
            </div>
            <div class="rounded-2xl bg-brand-600 px-4 py-2.5 text-white shadow-sm shadow-brand-600/20">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-brand-100">Pendentes</p>
                <p class="text-lg font-bold tracking-tight"><x-money :value="$pendingTotal" /></p>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.invoices.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label for="status" class="block text-xs font-medium text-slate-500">Situação</label>
            <select name="status" id="status" class="mt-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                <option value="">Todas</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($filterStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="match_id" class="block text-xs font-medium text-slate-500">Partida</label>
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
        @if ($filterStatus || $filterMatchId)
            <a href="{{ route('admin.invoices.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Limpar</a>
        @endif
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm">
        @if ($invoices->isEmpty())
            <p class="px-6 py-16 text-center text-sm text-slate-500">Nenhuma invoice encontrada.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">#</th>
                            <th class="px-5 py-3">Jogador</th>
                            <th class="px-5 py-3">Partida</th>
                            <th class="px-5 py-3">Valor</th>
                            <th class="px-5 py-3">Situação</th>
                            <th class="px-5 py-3">Criada em</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($invoices as $invoice)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 font-mono text-xs text-slate-400">#{{ str_pad((string) $invoice->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-4 font-medium text-slate-900">{{ $invoice->player->name }}</td>
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $invoice->match->home_team }} <span class="text-slate-400">x</span> {{ $invoice->match->away_team }}
                                    <p class="text-xs text-slate-400">{{ $invoice->match->starts_at->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-800"><x-money :value="$invoice->amount" /></td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.invoices.update', $invoice) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-full border-0 py-1 pl-3 pr-8 text-xs font-semibold ring-1 {{ $invoice->status->badgeClasses() }} focus:ring-2 focus:ring-brand-500">
                                            @foreach ($statuses as $value => $label)
                                                <option value="{{ $value }}" @selected($invoice->status->value === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <noscript><button type="submit" class="ml-1 text-xs underline">Atualizar</button></noscript>
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-400">{{ $invoice->created_at->translatedFormat('d/m/Y H:i') }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.registrations.show', $invoice->registration_id) }}" class="font-semibold text-brand-700 hover:underline">Ver inscrição</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
@endsection
