@extends('layouts.admin')

@section('title', 'Inscrição de '.$registration->player->name)

@section('content')
    <a href="{{ route('admin.registrations.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">&larr; Jogadores inscritos</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-bold text-slate-900">{{ $registration->player->name }}</h1>
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $registration->status->badgeClasses() }}">
                        {{ $registration->status->label() }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-slate-500">Inscrito em {{ $registration->created_at->translatedFormat('d/m/Y \à\s H:i') }}</p>

                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">E-mail</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $registration->player->email ?: 'Não informado' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Telefone</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $registration->player->phone ?: 'Não informado' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 rounded-xl bg-slate-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Partida</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $registration->match->home_team }} x {{ $registration->match->away_team }}</p>
                    <p class="mt-0.5 text-sm text-slate-500">
                        {{ $registration->match->starts_at->translatedFormat('d/m/Y \à\s H:i') }} &middot; {{ $registration->match->location }}
                    </p>
                    <a href="{{ route('admin.matches.show', $registration->match) }}" class="mt-2 inline-block text-sm font-semibold text-brand-700 hover:underline">Ver partida</a>
                </div>
            </section>

            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Dados do jogador</h2>
                <p class="mt-1 text-sm text-slate-500">Corrija o nome informado na inscrição ou marque o jogador como desistente.</p>

                <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <div class="min-w-0 flex-1">
                        <label for="name" class="block text-xs font-medium text-slate-500">Nome</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $registration->player->name) }}" maxlength="120" required
                               class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('name') border-rose-400 @enderror">
                        @error('name')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status" class="block text-xs font-medium text-slate-500">Situação</label>
                        <select name="status" id="status" class="mt-1 w-44 max-w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('status') border-rose-400 @enderror">
                            @foreach (\App\Enums\RegistrationStatus::options() as $value => $label)
                                <option value="{{ $value }}" @selected($registration->status->value === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 hover:bg-brand-700">Salvar dados</button>
                </form>
            </section>

            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Time do jogador</h2>
                <p class="mt-1 text-sm text-slate-500">A troca de time não altera a invoice já gerada.</p>

                <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="team" class="block text-xs font-medium text-slate-500">Time</label>
                        <select name="team" id="team" class="mt-1 w-64 max-w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                            <option value="home" @selected($registration->team === \App\Enums\Team::Home)>{{ $registration->match->home_team }}</option>
                            <option value="away" @selected($registration->team === \App\Enums\Team::Away)>{{ $registration->match->away_team }}</option>
                        </select>
                    </div>
                    <button type="submit" class="rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 hover:bg-brand-700">Salvar time</button>
                </form>
            </section>
        </div>

        <aside>
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-400">Invoice</h2>

                @if ($registration->invoice)
                    <p class="mt-3 text-3xl font-bold text-slate-900"><x-money :value="$registration->invoice->amount" /></p>
                    <span class="mt-2 inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $registration->invoice->status->badgeClasses() }}">
                        {{ $registration->invoice->status->label() }}
                    </span>
                    <p class="mt-4 text-xs text-slate-400">
                        Gerada em {{ $registration->invoice->created_at->translatedFormat('d/m/Y \à\s H:i') }}.
                        O valor foi capturado da partida no momento da inscrição.
                    </p>

                    @if ($registration->invoice->payment_provider)
                        <p class="mt-2 text-[11px] text-slate-400">
                            Pagamento: {{ $registration->invoice->payment_provider === 'mercadopago' ? 'Mercado Pago' : 'PIX manual' }}
                            @if ($registration->invoice->payment_id)
                                &middot; ID {{ $registration->invoice->payment_id }}
                            @endif
                            @if ($registration->invoice->paid_at)
                                &middot; pago em {{ $registration->invoice->paid_at->translatedFormat('d/m/Y H:i') }}
                            @endif
                        </p>
                    @endif

                    <form method="POST" action="{{ route('admin.invoices.update', $registration->invoice) }}" class="mt-5">
                        @csrf
                        @method('PATCH')
                        <label for="status" class="block text-xs font-medium text-slate-500">Situação</label>
                        <div class="mt-1 flex gap-2">
                            <select name="status" id="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                @foreach (\App\Enums\InvoiceStatus::options() as $value => $label)
                                    <option value="{{ $value }}" @selected($registration->invoice->status->value === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-800">OK</button>
                        </div>
                    </form>
                @else
                    <p class="mt-3 text-sm text-slate-500">Nenhuma invoice gerada.</p>
                @endif
            </section>
        </aside>
    </div>
@endsection
