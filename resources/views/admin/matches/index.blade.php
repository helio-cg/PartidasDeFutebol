@extends('layouts.admin')

@section('title', 'Partidas')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Partidas</h1>
            <p class="mt-1 text-sm text-slate-500">Cadastre partidas e compartilhe o link público de inscrição.</p>
        </div>
        <a href="{{ route('admin.matches.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 transition hover:bg-brand-700">
            <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova partida
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm">
        @if ($matches->isEmpty())
            <div class="px-6 py-16 text-center">
                <h2 class="font-semibold text-slate-800">Nenhuma partida cadastrada</h2>
                <p class="mt-1 text-sm text-slate-500">Crie a primeira partida para começar a receber inscrições.</p>
                <a href="{{ route('admin.matches.create') }}" class="mt-4 inline-flex rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 hover:bg-brand-700">
                    Cadastrar partida
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Partida</th>
                            <th class="px-5 py-3">Data e local</th>
                            <th class="px-5 py-3">Valor</th>
                            <th class="px-5 py-3">Inscritos</th>
                            <th class="px-5 py-3">Situação</th>
                            <th class="px-5 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($matches as $match)
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <a href="{{ route('admin.matches.show', $match) }}" class="font-semibold text-slate-900 hover:text-brand-700">
                                            {{ $match->home_team }} <span class="text-slate-400">x</span> {{ $match->away_team }}
                                        </a>
                                        @if ($match->is_current)
                                            <span class="bg-brand-600 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">Atual</span>
                                        @endif
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-400">Invoices: {{ $match->invoices_count }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    <p>{{ $match->starts_at->translatedFormat('d/m/Y \à\s H:i') }}</p>
                                    <p class="text-xs text-slate-400">{{ $match->location }}</p>
                                </td>
                                <td class="px-5 py-4 font-medium text-slate-700"><x-money :value="$match->registration_fee" /></td>
                                <td class="px-5 py-4 text-slate-600">{{ $match->registrations_count }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $match->is_open ? 'bg-brand-50 text-brand-700 ring-brand-200' : 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                        {{ $match->is_open ? 'Aberta' : 'Encerrada' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('admin.matches.show', $match) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Ver</a>
                                        <a href="{{ route('admin.matches.edit', $match) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Editar</a>
                                        @unless ($match->is_current)
                                            <form method="POST" action="{{ route('admin.matches.current', $match) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-brand-200 px-2.5 py-1.5 text-xs font-medium text-brand-700 hover:bg-brand-50">Publicar</button>
                                            </form>
                                        @endunless
                                        <form method="POST" action="{{ route('admin.matches.toggle', $match) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border px-2.5 py-1.5 text-xs font-medium {{ $match->is_open ? 'border-rose-200 text-rose-600 hover:bg-rose-50' : 'border-brand-200 text-brand-700 hover:bg-brand-50' }}">
                                                {{ $match->is_open ? 'Encerrar' : 'Reabrir' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $matches->links() }}
            </div>
        @endif
    </div>
@endsection
