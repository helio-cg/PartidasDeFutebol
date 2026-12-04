@extends('layouts.admin')

@section('title', 'Painel')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-600">Visão geral</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Painel</h1>
            <p class="mt-1 text-sm text-slate-500">Acompanhe as partidas, inscrições e invoices em um só lugar.</p>
        </div>
        <a href="{{ route('admin.matches.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 transition hover:bg-brand-700">
            <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova partida
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-slate-500">Partidas</p>
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M8 3v3M16 3v3M3 9.5h18"/></svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $matchesCount }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $openMatchesCount }} com inscrições abertas</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-emerald-600 p-5 text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5">
            <span aria-hidden="true" class="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-white/10 blur-2xl"></span>
            <div class="relative flex items-start justify-between gap-2">
                <p class="flex items-center gap-1.5 text-xs font-medium text-emerald-100">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Total arrecadado
                </p>
                <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-semibold ring-1 ring-white/20">{{ $paidInvoicesCount }} paga(s)</span>
            </div>
            <p class="relative mt-2 text-3xl font-bold tracking-tight"><x-money :value="$paidInvoicesTotal" /></p>
            <p class="relative mt-1 text-xs text-emerald-100">invoices pagas</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-brand-600 p-5 text-white shadow-lg shadow-brand-600/20 transition hover:-translate-y-0.5">
            <span aria-hidden="true" class="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-white/10 blur-2xl"></span>
            <div class="relative flex items-start justify-between gap-2">
                <p class="flex items-center gap-1.5 text-xs font-medium text-brand-100">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Jogadores inscritos
                </p>
                <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-semibold ring-1 ring-white/20">{{ $playersCount }} cadastrados</span>
            </div>
            <p class="relative mt-2 text-3xl font-bold tracking-tight">{{ $registrationsCount }}</p>
            <p class="relative mt-1 text-xs text-brand-100">inscrições registradas</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-ink p-5 text-white shadow-sm transition hover:-translate-y-0.5">
            <span aria-hidden="true" class="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-white/10 blur-2xl"></span>
            <p class="relative flex items-center gap-1.5 text-xs font-medium text-slate-300">
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2Z"/><path d="M9 7h6M9 11h6M9 15h4"/></svg>
                Invoices pendentes
            </p>
            <p class="relative mt-2 text-3xl font-bold tracking-tight">{{ $pendingInvoicesCount }}</p>
            <p class="relative mt-1 text-xs text-slate-400">Total de <x-money :value="$pendingInvoicesTotal" /></p>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Próximas partidas</h2>
                <p class="text-xs text-slate-400">Clique em gerenciar para ver inscritos e invoices.</p>
            </div>
            <a href="{{ route('admin.matches.index') }}" class="rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">Ver todas</a>
        </div>

        @if ($latestMatches->isEmpty())
            <p class="px-5 py-12 text-center text-sm text-slate-500">Nenhuma partida cadastrada ainda.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Partida</th>
                            <th class="px-5 py-3">Data</th>
                            <th class="px-5 py-3">Inscritos</th>
                            <th class="px-5 py-3">Situação</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($latestMatches as $match)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-medium text-slate-900">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span>{{ $match->home_team }} <span class="text-slate-400">x</span> {{ $match->away_team }}</span>
                                        @if ($match->is_current)
                                            <span class="rounded-full bg-brand-600 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">Atual</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $match->starts_at->translatedFormat('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $match->registrations_count }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $match->is_open ? 'bg-brand-50 text-brand-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $match->is_open ? 'Aberta' : 'Encerrada' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.matches.show', $match) }}" class="font-semibold text-brand-700 hover:underline">Gerenciar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
