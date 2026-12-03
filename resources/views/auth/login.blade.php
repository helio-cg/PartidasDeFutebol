<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar &middot; Partidas de Futebol</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-canvas px-4 py-10 font-sans text-slate-800 antialiased">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-brand-600 shadow-lg shadow-brand-600/25 text-white">
                <svg viewBox="0 0 24 24" fill="none" class="size-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7.5l3 2.2-1.1 3.6h-3.8L9 9.7l3-2.2Z"/>
                    <path d="M12 3v4.5M4.6 9.2l4.4.5M7 20l3-3.7M17 20l-3-3.7M19.4 9.2l-4.4.5"/>
                </svg>
            </span>
            <h1 class="mt-4 text-2xl font-bold text-slate-900">Área administrativa</h1>
            <p class="mt-1 text-sm text-slate-500">Entre para gerenciar partidas, jogadores e invoices.</p>
        </div>

        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.flash')

            <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-slate-900 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('email') border-rose-400 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Senha</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password"
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-slate-900 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 @error('password') border-rose-400 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Lembrar de mim
                </label>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-5 py-2.5 font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                    Entrar
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            <a href="{{ route('home') }}" class="font-medium text-brand-700 hover:underline">&larr; Voltar ao site</a>
        </p>
    </div>
</body>
</html>
