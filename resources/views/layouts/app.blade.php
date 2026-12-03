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
        <div class="absolute -left-24 -top-24 size-72 rounded-full bg-green-400/30 blur-3xl animate-float-slow"></div>
        <div class="absolute -right-24 top-1/3 size-80 rounded-full bg-yellow-300/25 blur-3xl animate-float-slower"></div>
        <div class="absolute bottom-0 left-1/3 size-72 rounded-full bg-green-300/20 blur-3xl animate-float-slow"></div>
    </div>

    <main class="relative z-10 mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="relative z-10 py-8 text-center text-xs text-slate-400">
        Partidas de Futebol &middot; inscrições simples e organizadas
    </footer>
</body>
</html>
