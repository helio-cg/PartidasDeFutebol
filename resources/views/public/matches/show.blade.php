@extends('layouts.app')

@section('title', $match->home_team . ' x ' . $match->away_team)

@section('content')
    <section class="relative overflow-hidden rounded-xl bg-white shadow-[0_30px_80px_-40px_rgba(21,128,61,0.55)]">
        <div class="relative overflow-hidden bg-gradient-to-br from-green-700 via-green-800 to-green-900 px-5 py-5 text-white sm:px-8 sm:py-7">
            <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-20 size-48 rounded-full bg-white/10 blur-2xl animate-float-slow"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 -left-10 size-40 rounded-full bg-yellow-300/20 blur-2xl animate-float-slower"></div>
            <div class="relative">
            <div class="flex items-start justify-between gap-4">
                <span
                    class="inline-flex items-center gap-1.5 rounded-md bg-white/15 px-2.5 py-1 text-[11px] font-semibold ring-1 ring-white/20">
                    <span class="size-1.5 {{ $match->is_open ? 'bg-yellow-300' : 'bg-rose-300' }}"></span>
                    {{ $match->is_open ? 'Inscrições abertas' : 'Inscrições encerradas' }}
                </span>
                <div class="text-right">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-yellow-200">Valor da inscrição</p>
                    <p class="text-lg font-bold leading-tight tracking-tight text-yellow-300 sm:text-2xl"><x-money :value="$match->registration_fee" /></p>
                    <p class="mt-0.5 text-[10px] font-medium text-white/80">Arrecadado: <x-money :value="$paidTotal" /></p>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-center gap-3 text-center">
                <h1 class="min-w-0 break-words text-sm font-bold leading-tight sm:text-3xl">{{ $match->home_team }}</h1>
                <span
                    class="shrink-0 rounded bg-yellow-300 px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest text-zinc-900">vs</span>
                <h1 class="min-w-0 break-words text-sm font-bold leading-tight sm:text-3xl">{{ $match->away_team }}</h1>
            </div>
            </div>
        </div>

        <div class="grid grid-cols-2 divide-x divide-slate-100 border-t border-slate-100">
            <div class="px-4 py-3">
                <p class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wide text-green-700">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5 text-green-600" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M8 3v3M16 3v3M3 9.5h18"/></svg>
                    Data e horário
                </p>
                <p class="mt-0.5 text-xs font-medium text-slate-800 sm:text-sm">
                    {{ $match->starts_at->translatedFormat('d/m/Y \à\s H:i') }}</p>
            </div>
            <div class="px-4 py-3">
                <p class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wide text-green-700">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5 text-green-600" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    Local
                </p>
                <p class="mt-0.5 line-clamp-2 text-xs font-medium leading-snug text-slate-800 sm:text-sm"
                    title="{{ $match->location }}">{{ $match->location }}</p>
            </div>
        </div>

        <div class="border-t border-slate-100 px-4 py-3">
            <p class="flex items-start gap-1.5 text-[11px] leading-relaxed text-slate-500">
                <svg viewBox="0 0 24 24" fill="none" class="mt-px size-3.5 shrink-0 text-green-600" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8v.5"/></svg>
                <span>O valor que sobrar será usado para consumo e confraternização no local.</span>
            </p>
        </div>

        @if ($match->is_open)
            <div class="border-t border-slate-100 px-4 py-5 text-center sm:py-6">
                <p class="text-xs font-medium text-slate-500">Leva menos de 1 minuto para se inscrever</p>
                <div class="relative mt-3 inline-block">
                    <span class="absolute -inset-2 animate-glow rounded-xl bg-yellow-400/40 blur-xl" aria-hidden="true"></span>
                    <span class="absolute -inset-1 rounded-xl bg-yellow-300/30 blur-md" aria-hidden="true"></span>
                    <button type="button" data-open-registration
                        class="relative inline-flex w-full max-w-xs items-center justify-center gap-2 overflow-hidden rounded-lg bg-yellow-400 px-7 py-3.5 text-base font-bold text-zinc-900 shadow-xl shadow-yellow-500/30 transition hover:-translate-y-0.5 hover:bg-yellow-300 focus:outline-none focus:ring-4 focus:ring-yellow-400/50">
                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 w-1/3 bg-white/50 blur-sm animate-shine"></span>
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 7h16v3a2 2 0 0 0 0 4v3H4v-3a2 2 0 0 0 0-4V7Z"/>
                            <path d="M9 7v10"/>
                        </svg>
                        Fazer minha inscrição
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Inscrição e pagamento via PIX em poucos passos</p>
            </div>
        @else
            <div class="border-t border-slate-100 px-4 py-4 text-center">
                <p class="text-xs font-semibold text-rose-600">Inscrições encerradas</p>
                <p class="mt-0.5 text-[11px] text-slate-400">Esta partida não está mais aceitando novos jogadores.</p>
            </div>
        @endif
    </section>

    @if (session('registration_success'))
        @php($success = session('registration_success'))
        <div class="mt-4 rounded-xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-emerald-50 p-4 shadow-[0_20px_50px_-30px_rgba(16,185,129,0.7)] sm:p-5">
            <div class="flex items-start gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center bg-emerald-600 text-white shadow-lg shadow-emerald-600/30">
                    <svg viewBox="0 0 24 24" fill="none" class="size-5" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <h2 class="text-sm font-semibold text-emerald-900">Inscrição confirmada!</h2>
                    <p class="mt-0.5 text-xs text-emerald-800">
                        <strong>{{ $success['name'] }}</strong> &middot; time <strong>{{ $success['team'] }}</strong>
                        &middot; invoice de <strong><x-money :value="$success['amount']" /></strong>.
                    </p>

                    @if ($paymentsAvailable && !empty($success['invoice_id']))
                        <button type="button" data-pix
                            data-pix-url="{{ route('public.invoices.pix', [$match->public_id, $success['invoice_id']]) }}"
                            data-pix-player="{{ $success['name'] }}"
                            data-pix-amount="R$ {{ number_format((float) $success['amount'], 2, ',', '.') }}"
                            class="relative mt-3 inline-flex items-center gap-2 overflow-hidden rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-green-600/30 transition hover:bg-green-700">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 w-1/3 bg-white/50 blur-sm animate-shine"></span>
                            <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4z"/><path d="M15 15h2v2h-2zM19 15h1v1h-1zM15 19h1v1h-1zM19 19h1v1h-1z"/></svg>
                            Pagar agora com PIX
                        </button>
                        <p class="mt-1.5 text-[11px] text-emerald-700">Se fechar o QR Code, toque na aba do seu time e em Fazer PIX.</p>
                        <button type="button" data-auto-pix data-pix
                            data-pix-url="{{ route('public.invoices.pix', [$match->public_id, $success['invoice_id']]) }}"
                            data-pix-player="{{ $success['name'] }}"
                            data-pix-amount="R$ {{ number_format((float) $success['amount'], 2, ',', '.') }}"
                            class="hidden" aria-hidden="true" tabindex="-1"></button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @php($defaultTeam = session('registration_success.team_value') ?? ($homePlayers->isEmpty() && $awayPlayers->isNotEmpty() ? 'away' : 'home'))
    <section class="mt-6">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="flex items-center gap-1.5 text-sm font-bold uppercase tracking-wide text-slate-500">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4 text-green-500" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Times
                </h2>
                <p class="mt-0.5 text-[11px] text-slate-400">Clique no nome para ver seu time e pagar.</p>
            </div>
            <p class="hidden items-center gap-1 text-[11px] text-slate-400 sm:flex">
                Pagamento confirmado aparece como
                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    Pago
                </span>
            </p>
        </div>

        @php($teamGroups = [['key' => 'home', 'team' => $match->home_team, 'players' => $homePlayers], ['key' => 'away', 'team' => $match->away_team, 'players' => $awayPlayers]])

        <div class="mt-2 grid grid-cols-2 divide-x divide-slate-200 overflow-hidden rounded-t-xl border border-slate-200 shadow-[0_18px_40px_-30px_rgba(21,128,61,0.8)]" role="tablist"
            aria-label="Times">
            @foreach ($teamGroups as $group)
                @php($active = $defaultTeam === $group['key'])
                <button type="button" id="team-tab-{{ $group['key'] }}" role="tab"
                    aria-selected="{{ $active ? 'true' : 'false' }}" aria-controls="team-panel-{{ $group['key'] }}"
                    data-team-tab="{{ $group['key'] }}"
                    class="border-b-2 px-2 py-3.5 text-center transition-all duration-300 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-yellow-400/50 {{ $active ? 'border-yellow-400 bg-zinc-900 text-yellow-300' : 'border-transparent bg-zinc-50 text-zinc-600 hover:bg-white hover:text-zinc-900' }}">
                    <span class="line-clamp-2 block w-full break-words text-[11px] font-black leading-tight tracking-tight sm:text-base"
                        title="{{ $group['team'] }}">{{ $group['team'] }}</span>
                </button>
            @endforeach
        </div>

        @foreach ($teamGroups as $group)
            <div id="team-panel-{{ $group['key'] }}" role="tabpanel" aria-labelledby="team-tab-{{ $group['key'] }}"
                data-team-panel="{{ $group['key'] }}"
                class="overflow-hidden rounded-b-xl border border-t-0 border-slate-200 bg-white {{ $defaultTeam === $group['key'] ? '' : 'hidden' }}">
                <div class="flex items-center justify-between gap-2 border-b border-green-100 bg-green-50/80 px-3 py-1.5">
                    <p class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wide text-green-700">
                    <svg viewBox="0 0 24 24" fill="none" class="size-3.5 text-green-600" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Jogadores
                </p>
                    <span
                        class="shrink-0 rounded bg-white px-2 py-0.5 text-[10px] font-semibold text-slate-500 ring-1 ring-slate-200">{{ $group['players']->count() }}</span>
                </div>

                @if ($group['players']->isEmpty())
                    <p class="px-3 py-6 text-center text-[11px] text-slate-400">Nenhum jogador ainda</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($group['players'] as $registration)
                            @php($invoice = $registration->invoice)
                            @php($withdrawn = $registration->status === \App\Enums\RegistrationStatus::Withdrawn)
                            <li class="flex items-center justify-between gap-2 px-3 py-2 transition hover:bg-green-50/40 {{ $withdrawn ? 'opacity-70' : '' }}">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span class="flex size-6 shrink-0 items-center justify-center rounded bg-green-50 text-[10px] font-bold text-green-700">
                                        {{ mb_strtoupper(mb_substr($registration->player->name, 0, 1)) }}
                                    </span>
                                    <span class="min-w-0 truncate text-xs font-medium text-slate-700 sm:text-sm {{ $withdrawn ? 'line-through' : '' }}"
                                        title="{{ $registration->player->name }}">{{ $registration->player->name }}</span>
                                </div>

                                @if ($withdrawn)
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded bg-rose-50 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-rose-700">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                        Desistente
                                    </span>
                                @elseif ($invoice && $invoice->status === \App\Enums\InvoiceStatus::Paid)
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded bg-emerald-50 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-emerald-700">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-3" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        Pago
                                    </span>
                                @elseif ($invoice && $invoice->status === \App\Enums\InvoiceStatus::Refunded)
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded bg-sky-50 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-sky-700">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9"/><path d="M3 3v6h6"/></svg>
                                        Reembolsado
                                    </span>
                                @elseif ($invoice && $invoice->status === \App\Enums\InvoiceStatus::Pending && $paymentsAvailable)
                                    <button type="button" data-pix
                                        data-pix-url="{{ route('public.invoices.pix', [$match->public_id, $invoice->id]) }}"
                                        data-pix-player="{{ $registration->player->name }}"
                                        data-pix-amount="R$ {{ number_format((float) $invoice->amount, 2, ',', '.') }}"
                                        class="inline-flex shrink-0 items-center gap-1 rounded-md bg-green-600 px-2.5 py-1.5 text-[10px] font-semibold uppercase tracking-wide text-white transition hover:bg-green-700 sm:text-[11px]">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4z"/><path d="M15 15h2v2h-2zM19 15h1v1h-1zM15 19h1v1h-1zM19 19h1v1h-1z"/></svg>
                                        Fazer PIX
                                    </button>
                                @elseif ($invoice && $invoice->status === \App\Enums\InvoiceStatus::Cancelled)
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded bg-rose-50 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-rose-700">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                        Cancelado
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded bg-amber-50 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-amber-700">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                        Pendente
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </section>

    @if ($match->is_open)
        <dialog id="registration-dialog"
            class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-xl border border-slate-200 bg-white p-0 text-slate-800 shadow-[0_0_80px_-20px_rgba(21,128,61,0.55)] backdrop:bg-slate-900/60">
            <div class="relative flex items-start justify-between gap-3 overflow-hidden border-b border-slate-100 px-5 py-4 sm:px-6">
                <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-10 size-28 bg-green-100 blur-2xl"></div>
                <div class="relative flex items-start gap-3">
                    <span
                        class="inline-flex shrink-0 items-center gap-1 rounded bg-zinc-900 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-yellow-300">
                        <svg viewBox="0 0 24 24" fill="none" class="size-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M3 12h18M5.5 5.5l13 13M18.5 5.5l-13 13"/></svg>
                        Passo 2
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Faça sua inscrição</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Informe seu nome e escolha o time em que quer jogar.</p>
                    </div>
                </div>
                <button type="button" data-close-registration
                    class="rounded-lg px-2 text-xl leading-none text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                    aria-label="Fechar">&times;</button>
            </div>

            <form method="POST" action="{{ route('public.matches.store', $match->public_id) }}"
                class="space-y-4 px-5 py-5 sm:px-6">
                @csrf

                <div>
                    <label for="name" class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <svg viewBox="0 0 24 24" fill="none" class="size-3.5 text-green-500" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg>
                        Seu nome
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        maxlength="120" autocomplete="name" autofocus placeholder="Digite seu nome completo"
                        class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 transition placeholder:text-slate-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('name') border-rose-400 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email"
                        class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <svg viewBox="0 0 24 24" fill="none" class="size-3.5 text-green-500" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        E-mail <span class="normal-case text-slate-400">(opcional)</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" maxlength="255"
                        autocomplete="email" placeholder="Para receber o comprovante"
                        class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 transition placeholder:text-slate-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-500/20 @error('email') border-rose-400 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <svg viewBox="0 0 24 24" fill="none" class="size-3.5 text-green-500" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.4 3 8.4 7 9 4-0.6 7-4.6 7-9V6l-7-3Z"/></svg>
                        Escolha seu time
                    </span>
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        @foreach ($teamOptions as $value => $label)
                            <label
                                class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:border-green-300 has-[:checked]:border-green-600 has-[:checked]:bg-green-50 has-[:checked]:text-green-800 has-[:checked]:ring-2 has-[:checked]:ring-green-500/20">
                                <input type="radio" name="team" value="{{ $value }}"
                                    @checked(old('team', array_key_first($teamOptions)) === $value)
                                    class="size-4 border-slate-300 text-green-600 focus:ring-green-500">
                                <span class="min-w-0 truncate">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('team')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="relative inline-flex w-full items-center justify-center gap-2 overflow-hidden rounded-lg bg-yellow-400 px-5 py-3 text-base font-semibold text-zinc-900 shadow-lg shadow-yellow-500/30 transition hover:-translate-y-0.5 hover:bg-yellow-300 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2">
                    <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 w-1/3 bg-white/50 blur-sm animate-shine"></span>
                    <svg viewBox="0 0 24 24" fill="none" class="size-5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    Confirmar inscrição
                </button>

                <p class="text-center text-[11px] text-slate-400">
                    Após confirmar, o QR Code PIX aparecerá na tela para pagamento.
                </p>
            </form>
        </dialog>
    @endif

    <dialog id="pix-dialog"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-slate-200 bg-white p-0 text-slate-800 shadow-[0_0_80px_-20px_rgba(21,128,61,0.55)] backdrop:bg-slate-900/50">
        <div class="relative flex items-center justify-between overflow-hidden border-b border-slate-100 px-4 py-3">
            <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-10 size-28 bg-green-100 blur-2xl"></div>
            <h2 class="relative flex items-center gap-2 text-sm font-semibold text-slate-900">
                <svg viewBox="0 0 24 24" fill="none" class="size-4 text-green-600" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4z"/><path d="M15 15h2v2h-2zM19 15h1v1h-1zM15 19h1v1h-1zM19 19h1v1h-1z"/></svg>
                Pagamento via PIX
            </h2>
            <button type="button" data-pix-close
                class="rounded-lg px-2 text-xl leading-none text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Fechar">&times;</button>
        </div>
        <div class="px-4 py-4 text-sm">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs text-slate-500">Jogador</p>
                    <p class="truncate font-semibold text-slate-900" data-pix-player></p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Valor</p>
                    <p class="text-xl font-bold tracking-tight text-slate-900" data-pix-amount></p>
                </div>
            </div>

            <div data-pix-loading class="mt-4 hidden flex items-center gap-2 text-xs text-slate-500">
                <span class="size-4 animate-spin border-2 border-green-200 border-t-green-600"></span>
                Gerando PIX...
            </div>

            <p data-pix-error class="mt-3 hidden bg-rose-50 px-3 py-2 text-xs text-rose-700"></p>

            <div data-pix-paid class="mt-3 hidden bg-emerald-50 px-3 py-3 text-sm text-emerald-800">
                <p class="flex items-center gap-1.5 font-semibold">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    Pagamento confirmado!
                </p>
                <p class="mt-0.5 text-xs">Atualize a página para ver o status atualizado.</p>
            </div>

            <div data-pix-content class="mt-3 hidden">
                <img data-pix-qr alt="QR Code PIX" class="mx-auto hidden size-48 rounded-lg border border-slate-200 bg-white p-1 shadow-[0_0_35px_-8px_rgba(21,128,61,0.5)]">
                <p data-pix-notice class="mt-2 hidden bg-amber-50 px-3 py-2 text-xs text-amber-800"></p>
                <p class="mt-2 text-xs text-slate-500">Abra o app do seu banco, escolha <strong>PIX copia e cola</strong> e
                    cole o código abaixo.</p>
                <textarea data-pix-code readonly rows="4"
                    class="mt-1 w-full resize-none rounded-lg border border-slate-300 bg-slate-50 p-2 font-mono text-[11px] text-slate-700"></textarea>
                <div class="flex flex-wrap items-center gap-2 pt-2">
                    <button type="button" data-pix-copy
                        class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-green-700">
                        <svg viewBox="0 0 24 24" fill="none" class="size-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="1"/><path d="M5 15V4a1 1 0 0 1 1-1h11"/></svg>
                        Copiar código PIX
                    </button>
                    <span data-pix-feedback class="text-xs font-medium text-emerald-700"></span>
                    <button type="button" data-pix-verify
                        class="ml-auto hidden items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                        <svg viewBox="0 0 24 24" fill="none" class="size-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg>
                        Verificar pagamento
                    </button>
                </div>
                <p data-pix-expires class="mt-2 hidden text-[11px] text-slate-400"></p>
                <p data-pix-provider-note class="mt-1 text-[11px] text-slate-400"></p>
            </div>
        </div>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('pix-dialog');
            if (!dialog) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            const playerEl = dialog.querySelector('[data-pix-player]');
            const amountEl = dialog.querySelector('[data-pix-amount]');
            const loadingEl = dialog.querySelector('[data-pix-loading]');
            const errorEl = dialog.querySelector('[data-pix-error]');
            const paidEl = dialog.querySelector('[data-pix-paid]');
            const contentEl = dialog.querySelector('[data-pix-content]');
            const qrEl = dialog.querySelector('[data-pix-qr]');
            const noticeEl = dialog.querySelector('[data-pix-notice]');
            const codeField = dialog.querySelector('[data-pix-code]');
            const feedback = dialog.querySelector('[data-pix-feedback]');
            const expiresEl = dialog.querySelector('[data-pix-expires]');
            const providerNote = dialog.querySelector('[data-pix-provider-note]');
            const verifyButton = dialog.querySelector('[data-pix-verify]');

            let currentUrl = null;
            let pollTimer = null;

            const stopPolling = () => {
                if (pollTimer) {
                    clearInterval(pollTimer);
                    pollTimer = null;
                }
            };

            const reset = () => {
                stopPolling();
                currentUrl = null;
                feedback.textContent = '';
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                paidEl.classList.add('hidden');
                contentEl.classList.add('hidden');
                loadingEl.classList.add('hidden');
                qrEl.classList.add('hidden');
                verifyButton.classList.add('hidden');
                noticeEl.classList.add('hidden');
                expiresEl.classList.add('hidden');
                codeField.value = '';
            };

            const requestPayment = async (url) => {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    credentials: 'same-origin',
                });

                let data = {};
                try {
                    data = await response.json();
                } catch (error) {}

                if (!response.ok || !data.ok) {
                    throw new Error(data.message || 'Não foi possível gerar o PIX agora.');
                }

                return data;
            };

            const showPaid = (data) => {
                stopPolling();
                loadingEl.classList.add('hidden');
                contentEl.classList.add('hidden');
                errorEl.classList.add('hidden');
                paidEl.classList.remove('hidden');
                if (data.player) playerEl.textContent = data.player;
                if (data.amount) amountEl.textContent = data.amount;
            };

            const showError = (message) => {
                stopPolling();
                loadingEl.classList.add('hidden');
                contentEl.classList.add('hidden');
                paidEl.classList.add('hidden');
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            };

            const render = (data) => {
                loadingEl.classList.add('hidden');
                errorEl.classList.add('hidden');
                paidEl.classList.add('hidden');
                contentEl.classList.remove('hidden');

                if (data.player) playerEl.textContent = data.player;
                if (data.amount) amountEl.textContent = data.amount;

                if (data.qr_code_data_uri) {
                    qrEl.src = data.qr_code_data_uri;
                    qrEl.classList.remove('hidden');
                } else {
                    qrEl.removeAttribute('src');
                    qrEl.classList.add('hidden');
                }

                codeField.value = data.copy_paste || '';
                noticeEl.textContent = data.notice || '';
                noticeEl.classList.toggle('hidden', !data.notice);

                if (data.expires_at_label) {
                    expiresEl.textContent = 'Este PIX expira em ' + data.expires_at_label + '.';
                    expiresEl.classList.remove('hidden');
                } else {
                    expiresEl.classList.add('hidden');
                }

                if (data.provider === 'mercadopago') {
                    providerNote.textContent = 'Pagamento confirmado automaticamente pelo Mercado Pago.';
                    verifyButton.classList.remove('hidden');
                    startPolling();
                } else {
                    providerNote.textContent = 'Confirmação manual pela organização.';
                    verifyButton.classList.add('hidden');
                    stopPolling();
                }
            };

            const startPolling = () => {
                stopPolling();
                let attempts = 0;

                pollTimer = setInterval(async () => {
                    attempts++;
                    if (attempts > 36) {
                        stopPolling();
                        return;
                    }

                    try {
                        const data = await requestPayment(currentUrl);
                        if (data.status === 'paid') showPaid(data);
                    } catch (error) {}
                }, 5000);
            };

            const openPayment = async (button) => {
                reset();
                currentUrl = button.dataset.pixUrl;
                playerEl.textContent = button.dataset.pixPlayer || '';
                amountEl.textContent = button.dataset.pixAmount || '';
                dialog.showModal();
                loadingEl.classList.remove('hidden');

                try {
                    const data = await requestPayment(currentUrl);
                    data.status === 'paid' ? showPaid(data) : render(data);
                } catch (error) {
                    showError(error.message);
                }
            };

            document.querySelectorAll('[data-pix]').forEach((button) => {
                button.addEventListener('click', () => openPayment(button));
            });

            verifyButton.addEventListener('click', async () => {
                if (!currentUrl) return;

                try {
                    const data = await requestPayment(currentUrl);
                    if (data.status === 'paid') {
                        showPaid(data);
                    } else {
                        render(data);
                        feedback.textContent = 'Pagamento ainda não identificado.';
                        setTimeout(() => {
                            feedback.textContent = '';
                        }, 2500);
                    }
                } catch (error) {
                    showError(error.message);
                }
            });

            dialog.querySelector('[data-pix-close]').addEventListener('click', () => {
                stopPolling();
                dialog.close();
            });

            dialog.querySelector('[data-pix-copy]').addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(codeField.value);
                    feedback.textContent = 'Código copiado!';
                } catch (error) {
                    codeField.select();
                    document.execCommand('copy');
                    feedback.textContent = 'Código copiado!';
                }

                setTimeout(() => {
                    feedback.textContent = '';
                }, 2500);
            });

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    stopPolling();
                    dialog.close();
                }
            });

            dialog.addEventListener('close', stopPolling);

            const autoPixButton = document.querySelector('[data-auto-pix]');

            if (autoPixButton) {
                window.setTimeout(() => autoPixButton.click(), 200);
            }
        })();
    </script>

    <script>
        (() => {
            const dialog = document.getElementById('registration-dialog');
            if (!dialog) return;

            document.querySelectorAll('[data-open-registration]').forEach((button) => {
                button.addEventListener('click', () => dialog.showModal());
            });

            dialog.querySelector('[data-close-registration]')?.addEventListener('click', () => dialog.close());

            dialog.addEventListener('cancel', (event) => event.preventDefault());

            @if ($errors->any())
                dialog.showModal();
            @endif
        })();
    </script>

    <script>
        (() => {
            const tabs = document.querySelectorAll('[data-team-tab]');
            const panels = document.querySelectorAll('[data-team-panel]');
            if (!tabs.length) return;

            const activate = (tab) => {
                tabs.forEach((item) => {
                    const active = item === tab;

                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                    item.classList.toggle('border-yellow-400', active);
                    item.classList.toggle('bg-zinc-900', active);
                    item.classList.toggle('text-yellow-300', active);
                    item.classList.toggle('border-transparent', !active);
                    item.classList.toggle('bg-zinc-50', !active);
                    item.classList.toggle('text-zinc-600', !active);
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.teamPanel !== tab.dataset.teamTab);
                });
            };

            tabs.forEach((tab) => tab.addEventListener('click', () => activate(tab)));
        })();
    </script>
@endsection
