@extends('layouts.admin')

@section('title', 'Nova partida')

@section('content')
    <a href="{{ route('admin.matches.index') }}" class="text-sm font-medium text-slate-500 hover:text-brand-700">&larr; Partidas</a>

    <div class="mt-4 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-xl font-bold text-slate-900">Cadastrar nova partida</h1>
        <p class="mt-1 text-sm text-slate-500">Depois de salvar, um link público de inscrição será gerado automaticamente.</p>

        <form method="POST" action="{{ route('admin.matches.store') }}" class="mt-6">
            @csrf
            @include('admin.matches._form', ['submitLabel' => 'Cadastrar partida'])
        </form>
    </div>
@endsection
