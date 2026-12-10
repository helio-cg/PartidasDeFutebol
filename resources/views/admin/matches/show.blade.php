@extends('layouts.admin')

@section('title', $match->home_team.' x '.$match->away_team)

@section('content')
    <a href="{{ route('admin.matches.index') }}" class="text-sm font-medium text-slate-500 hover:text-brand-700">&larr; Partidas</a>

    <div class="mt-4 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $match->is_open ? 'bg-brand-50 text-brand-700 ring-brand-200' : 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                        {{ $match->is_open ? 'Inscrições abertas' : 'Inscrições encerradas' }}
                    </span>
                    @if ($match->is_current)
                        <span class="inline-flex rounded-full bg-brand-600 px-2.5 py-0.5 text-xs font-semibold text-white">Partida atual</span>
                    @endif
                    <span class="text-xs text-slate-400">{{ $match->registrations->count() }} inscrito(s) &middot; {{ $match->invoices->count() }} invoice(s)</span>
                </div>
                <h1 class="mt-3 text-2xl font-bold text-slate-900">
                    {{ $match->home_team }} <span class="text-slate-400">x</span> {{ $match->away_team }}
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $match->starts_at->translatedFormat('l, d \d\e F \d\e Y \à\s H:i') }} &middot; {{ $match->location }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @unless ($match->is_current)
                    <form method="POST" action="{{ route('admin.matches.current', $match) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-xl border border-brand-200 px-3.5 py-2 text-sm font-medium text-brand-700 hover:bg-brand-50">Publicar na página inicial</button>
                    </form>
                @else
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-xl border border-brand-200 px-3.5 py-2 text-sm font-medium text-brand-700 hover:bg-brand-50">Ver página inicial</a>
                @endunless
                <a href="{{ route('admin.matches.edit', $match) }}" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Editar</a>
                <form method="POST" action="{{ route('admin.matches.toggle', $match) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded-xl border px-3.5 py-2 text-sm font-medium {{ $match->is_open ? 'border-rose-200 text-rose-600 hover:bg-rose-50' : 'border-brand-200 text-brand-700 hover:bg-brand-50' }}">
                        {{ $match->is_open ? 'Encerrar inscrições' : 'Reabrir inscrições' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.matches.destroy', $match) }}" onsubmit="return confirm('Remover esta partida e todas as inscrições/invoices vinculadas?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-500 hover:bg-slate-50">Excluir</button>
                </form>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Valor da inscrição</p>
                <p class="mt-1 text-lg font-semibold text-slate-900"><x-money :value="$match->registration_fee" /></p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Total arrecadado</p>
                <p class="mt-1 text-lg font-semibold text-emerald-700"><x-money :value="$paidTotal" /></p>
            </div>
            <div class="rounded-xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Time da casa</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $homeRegistrations->count() }} jogador(es)</p>
            </div>
            <div class="rounded-xl bg-slate-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Time visitante</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $awayRegistrations->count() }} jogador(es)</p>
            </div>
        </div>

        <div class="mt-5 rounded-xl bg-brand-50 px-4 py-3">
            <p class="text-xs font-semibold uppercase tracking-wide text-brand-700">Link público de inscrição</p>
            <div class="mt-1.5 flex flex-wrap items-center gap-2">
                <input id="public-link" type="text" readonly value="{{ $match->publicUrl() }}"
                       class="min-w-0 flex-1 rounded-lg border border-brand-200 bg-white px-3 py-2 text-sm text-slate-700">
                <button type="button" id="copy-link" class="rounded-lg bg-brand-600 px-3 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                    Copiar link
                </button>
                <a href="{{ $match->publicUrl() }}" target="_blank" rel="noopener" class="rounded-lg border border-brand-200 bg-white px-3 py-2 text-sm font-medium text-brand-700 hover:bg-brand-50">
                    Abrir
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        @foreach ([
            ['title' => $match->home_team, 'registrations' => $homeRegistrations, 'accent' => 'brand'],
            ['title' => $match->away_team, 'registrations' => $awayRegistrations, 'accent' => 'sky'],
        ] as $group)
            <section class="rounded-2xl bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">{{ $group['title'] }}</h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ $group['registrations']->count() }}</span>
                </div>

                @if ($group['registrations']->isEmpty())
                    <p class="px-5 py-10 text-center text-sm text-slate-500">Nenhum jogador neste time.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($group['registrations'] as $registration)
                            <li class="px-5 py-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('admin.registrations.show', $registration) }}" class="font-medium text-slate-900 hover:text-brand-700">
                                                {{ $registration->player->name }}
                                            </a>
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 {{ $registration->status->badgeClasses() }}">
                                                {{ $registration->status->label() }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 text-xs text-slate-400">
                                            Inscrito em {{ $registration->created_at->translatedFormat('d/m/Y H:i') }}
                                            @if ($registration->invoice)
                                                &middot; Invoice: <x-money :value="$registration->invoice->amount" />
                                            @endif
                                        </p>
                                    </div>
                                    @if ($registration->invoice)
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $registration->invoice->status->badgeClasses() }}">
                                            {{ $registration->invoice->status->label() }}
                                        </span>
                                    @endif
                                </div>

                                <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="mt-3 flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="text-xs text-slate-500" for="team-{{ $registration->id }}">Time:</label>
                                    <select name="team" id="team-{{ $registration->id }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                        <option value="home" @selected($registration->team === \App\Enums\Team::Home)>{{ $match->home_team }}</option>
                                        <option value="away" @selected($registration->team === \App\Enums\Team::Away)>{{ $match->away_team }}</option>
                                    </select>
                                    <label class="text-xs text-slate-500" for="status-{{ $registration->id }}">Situação:</label>
                                    <select name="status" id="status-{{ $registration->id }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                        @foreach (\App\Enums\RegistrationStatus::options() as $value => $label)
                                            <option value="{{ $value }}" @selected($registration->status->value === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Salvar</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>

    <script>
        document.getElementById('copy-link')?.addEventListener('click', async (event) => {
            const input = document.getElementById('public-link');
            const button = event.currentTarget;

            try {
                await navigator.clipboard.writeText(input.value);
                button.textContent = 'Copiado!';
                setTimeout(() => { button.textContent = 'Copiar link'; }, 1800);
            } catch (error) {
                input.select();
                document.execCommand('copy');
            }
        });
    </script>
@endsection
