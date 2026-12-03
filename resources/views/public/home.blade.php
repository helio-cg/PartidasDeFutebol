@extends('layouts.app')

@section('title', 'Partidas de Futebol')

@section('content')
    <section class="overflow-hidden rounded-3xl bg-brand-600 px-6 py-10 text-white shadow-lg shadow-brand-600/20 sm:px-10 sm:py-14">
        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-brand-200">Futebol entre amigos</p>
        <h1 class="mt-3 max-w-2xl text-3xl font-bold leading-tight sm:text-4xl">
            Encontre sua próxima partida e garanta sua vaga no time.
        </h1>
        <p class="mt-3 max-w-xl text-sm text-brand-100 sm:text-base">
            Escolha uma partida, informe seu nome, selecione o time e pague a inscrição pelo PIX. Simples assim.
        </p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="#partidas" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-brand-700 shadow-sm transition hover:bg-brand-50">
                Ver partidas abertas
                <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
            </a>
            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-brand-50 ring-1 ring-white/20">
                {{ $matches->count() }} {{ $matches->count() === 1 ? 'partida disponível' : 'partidas disponíveis' }}
            </span>
        </div>
    </section>

    <section class="mt-6 grid gap-3 sm:grid-cols-3">
        @foreach ([
            ['step' => '1', 'title' => 'Escolha a partida', 'text' => 'Veja data, local e valor da inscrição.'],
            ['step' => '2', 'title' => 'Faça sua inscrição', 'text' => 'Informe seu nome e o time que quer jogar.'],
            ['step' => '3', 'title' => 'Pague com PIX', 'text' => 'Use o código PIX e aguarde a confirmação.'],
        ] as $item)
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <span class="flex size-8 items-center justify-center rounded-full bg-brand-50 text-sm font-bold text-brand-700">{{ $item['step'] }}</span>
                <h2 class="mt-3 text-sm font-semibold text-slate-900">{{ $item['title'] }}</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $item['text'] }}</p>
            </div>
        @endforeach
    </section>

    <section id="partidas" class="mt-10 scroll-mt-24">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Partidas com inscrições abertas</h2>
                <p class="mt-1 text-sm text-slate-500">Toque em uma partida para ver os jogadores e se inscrever.</p>
            </div>
        </div>

        @if ($matches->isEmpty())
            <div class="mt-5 rounded-2xl bg-white px-6 py-14 text-center shadow-sm">
                <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                    <svg viewBox="0 0 24 24" fill="none" class="size-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7.5l3 2.2-1.1 3.6h-3.8L9 9.7l3-2.2Z"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-semibold text-slate-900">Nenhuma partida com inscrições abertas</h3>
                <p class="mt-1 text-sm text-slate-500">Assim que uma nova partida for publicada, ela aparece aqui.</p>
            </div>
        @else
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($matches as $match)
                    <a href="{{ $match->publicUrl() }}"
                       class="group flex flex-col rounded-2xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-700">
                                <span class="size-1.5 rounded-full bg-brand-500"></span>
                                Inscrições abertas
                            </span>
                            <div class="text-right">
                                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Inscrição</p>
                                <p class="text-xl font-bold tracking-tight text-slate-900"><x-money :value="$match->registration_fee" /></p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center gap-2 text-base font-bold text-slate-900">
                            <span class="min-w-0 truncate">{{ $match->home_team }}</span>
                            <span class="shrink-0 rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-widest text-slate-400">vs</span>
                            <span class="min-w-0 truncate">{{ $match->away_team }}</span>
                        </div>

                        <dl class="mt-3 space-y-1.5 text-xs text-slate-500">
                            <div class="flex items-center gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0 text-brand-400" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M8 3v3M16 3v3M3 9.5h18"/></svg>
                                <span>{{ $match->starts_at->translatedFormat('D, d/m/Y \à\s H:i') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0 text-brand-400" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                <span class="truncate">{{ $match->location }}</span>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                            <span class="text-slate-400">{{ $match->registrations_count }} inscrito(s)</span>
                            <span class="font-semibold text-brand-700 transition group-hover:translate-x-0.5">Ver partida &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
