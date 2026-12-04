@extends('layouts.app')

@section('title', 'Nenhuma partida publicada')

@section('content')
    <section class="mt-3 rounded-xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
        <span class="mx-auto flex size-12 items-center justify-center rounded-xl bg-green-50 text-green-600 shadow-[0_0_40px_-10px_rgba(21,128,61,0.6)]">
            <svg viewBox="0 0 24 24" fill="none" class="size-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7.5l3 2.2-1.1 3.6h-3.8L9 9.7l3-2.2Z"/>
            </svg>
        </span>
        <h1 class="mt-4 text-xl font-bold text-slate-900">Nenhuma partida publicada</h1>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
            Cadastre a partida na área administrativa e defina-a como partida atual para exibir a página de inscrição.
        </p>
        <a href="{{ route('admin.dashboard') }}"
           class="mt-5 inline-flex rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
            Ir para o painel
        </a>
    </section>
@endsection
