<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Partidas de Futebol')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-canvas font-sans text-slate-800 antialiased">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <div class="absolute -left-24 -top-24 size-72 rounded-full bg-brand-400/30 blur-3xl animate-float-slow"></div>
        <div class="absolute -right-24 top-1/3 size-80 rounded-full bg-fuchsia-400/20 blur-3xl animate-float-slower"></div>
        <div class="absolute bottom-0 left-1/3 size-72 rounded-full bg-cyan-300/20 blur-3xl animate-float-slow"></div>
    </div>

    <header class="relative z-10 border-b border-white/70 bg-canvas/85 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 whitespace-nowrap text-sm font-semibold text-slate-900 sm:text-base">
                <span class="flex size-9 items-center justify-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-600/30">
                    <svg viewBox="0 0 24 24" fill="none" class="size-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7.5l3 2.2-1.1 3.6h-3.8L9 9.7l3-2.2Z"/>
                        <path d="M12 3v4.5M4.6 9.2l4.4.5M7 20l3-3.7M17 20l-3-3.7M19.4 9.2l-4.4.5"/>
                    </svg>
                </span>
                Partidas de Futebol
            </a>
            <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap rounded-full px-3 py-2 text-xs font-medium text-slate-500 transition hover:bg-white hover:text-slate-900 sm:px-4 sm:text-sm">
                <span class="hidden sm:inline">Área administrativa</span>
                <span class="sm:hidden">Admin</span>
            </a>
        </div>
    </header>

    <main class="relative z-10 mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="relative z-10 py-8 text-center text-xs text-slate-400">
        Partidas de Futebol &middot; inscrições simples e organizadas
    </footer>
</body>
</html>
