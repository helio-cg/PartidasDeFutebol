@extends('layouts.admin')

@section('title', 'Editar partida')

@section('content')
    <a href="{{ route('admin.matches.show', $match) }}" class="text-sm font-medium text-slate-500 hover:text-brand-700">&larr; Voltar para a partida</a>

    <div class="mt-4 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-xl font-bold text-slate-900">Editar partida</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $match->home_team }} x {{ $match->away_team }}</p>

        <form method="POST" action="{{ route('admin.matches.update', $match) }}" class="mt-6">
            @csrf
            @method('PUT')
            @include('admin.matches._form', ['submitLabel' => 'Salvar alterações'])
        </form>
    </div>
@endsection
