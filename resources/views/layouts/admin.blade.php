<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel') &middot; Partidas de Futebol</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-canvas font-sans text-slate-800 antialiased">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <div class="absolute -right-32 -top-32 size-96 rounded-full bg-brand-300/20 blur-3xl animate-float-slower"></div>
        <div class="absolute -bottom-32 -left-32 size-96 rounded-full bg-fuchsia-300/10 blur-3xl animate-float-slow"></div>
    </div>

    <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('admin.dashboard') }}" class="order-1 flex items-center gap-2 font-semibold text-slate-900">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-600 text-white shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7.5l3 2.2-1.1 3.6h-3.8L9 9.7l3-2.2Z"/>
                        <path d="M12 3v4.5M4.6 9.2l4.4.5M7 20l3-3.7M17 20l-3-3.7M19.4 9.2l-4.4.5"/>
                    </svg>
                </span>
                <span class="hidden sm:inline">Partidas</span>
            </a>

            <nav class="order-3 flex w-full flex-wrap items-center gap-1 text-xs font-medium sm:order-2 sm:w-auto sm:flex-1 sm:text-sm">
                @php
                    $navLinks = [
                        ['route' => 'admin.dashboard', 'label' => 'Painel', 'active' => request()->routeIs('admin.dashboard'), 'icon' => '<svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>'],
                        ['route' => 'admin.matches.index', 'label' => 'Partidas', 'active' => request()->routeIs('admin.matches.*'), 'icon' => '<svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7.5l3 2.2-1.1 3.6h-3.8L9 9.7l3-2.2Z"/><path d="M12 3v4.5M4.6 9.2l4.4.5M7 20l3-3.7M17 20l-3-3.7M19.4 9.2l-4.4.5"/></svg>'],
                        ['route' => 'admin.registrations.index', 'label' => 'Jogadores', 'active' => request()->routeIs('admin.registrations.*'), 'icon' => '<svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3.5"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>'],
                        ['route' => 'admin.invoices.index', 'label' => 'Invoices', 'active' => request()->routeIs('admin.invoices.*'), 'icon' => '<svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2Z"/><path d="M9 7h6M9 11h6M9 15h4"/></svg>'],
                        ['route' => 'admin.payments.edit', 'label' => 'Pagamento', 'active' => request()->routeIs('admin.payments.*'), 'icon' => '<svg viewBox="0 0 24 24" fill="none" class="size-4 shrink-0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6.5 15h4"/></svg>'],
                    ];
                @endphp
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg px-2 py-2 transition sm:px-3 {{ $link['active'] ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        {!! $link['icon'] !!}
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="order-2 ml-auto flex items-center gap-2 sm:order-3 sm:ml-0">
                <span class="hidden text-sm text-slate-500 md:inline">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="relative z-10 mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 sm:py-10">
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>
