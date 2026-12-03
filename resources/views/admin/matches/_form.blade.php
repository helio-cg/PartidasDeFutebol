@php
    $startsAtValue = old('starts_at', $match->starts_at?->format('Y-m-d\TH:i'));
    $isOpen = old('is_open', $match->is_open ?? true);
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="home_team" class="block text-sm font-medium text-slate-700">Time da casa</label>
        <input type="text" name="home_team" id="home_team" value="{{ old('home_team', $match->home_team) }}" required maxlength="120"
               class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('home_team') border-rose-400 @enderror">
        @error('home_team')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="away_team" class="block text-sm font-medium text-slate-700">Time visitante</label>
        <input type="text" name="away_team" id="away_team" value="{{ old('away_team', $match->away_team) }}" required maxlength="120"
               class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('away_team') border-rose-400 @enderror">
        @error('away_team')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="starts_at" class="block text-sm font-medium text-slate-700">Data e horário</label>
        <input type="datetime-local" name="starts_at" id="starts_at" value="{{ $startsAtValue }}" required
               class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('starts_at') border-rose-400 @enderror">
        @error('starts_at')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="registration_fee" class="block text-sm font-medium text-slate-700">Valor da inscrição (R$)</label>
        <input type="number" name="registration_fee" id="registration_fee" value="{{ old('registration_fee', $match->registration_fee) }}" required min="0" step="0.01"
               class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('registration_fee') border-rose-400 @enderror">
        @error('registration_fee')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
        <p class="mt-1 text-xs text-slate-400">Alterações futuras não modificam invoices já geradas.</p>
    </div>

    <div class="sm:col-span-2">
        <label for="location" class="block text-sm font-medium text-slate-700">Local da partida</label>
        <input type="text" name="location" id="location" value="{{ old('location', $match->location) }}" required maxlength="255"
               placeholder="Ex.: Arena do Bairro — Campo 2"
               class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('location') border-rose-400 @enderror">
        @error('location')<p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
        <label class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3">
            <input type="checkbox" name="is_open" value="1" @checked($isOpen) class="mt-0.5 size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            <span>
                <span class="block text-sm font-medium text-slate-800">Inscrições abertas</span>
                <span class="block text-xs text-slate-500">Desmarque para encerrar novas inscrições nesta partida.</span>
            </span>
        </label>
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.matches.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Cancelar</a>
    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 transition hover:bg-brand-700">
        {{ $submitLabel }}
    </button>
</div>
