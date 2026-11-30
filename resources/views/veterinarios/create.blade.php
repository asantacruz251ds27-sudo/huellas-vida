@extends('layouts.app')

@section('titulo', 'Registrar veterinario')

@section('contenido')
    <h1>Registrar veterinario</h1>

    <form method="POST" novalidate action="{{ route('veterinarios.store') }}">
        @csrf
        @include('veterinarios._form')

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('veterinarios.index') }}">Cancelar</a>
        </div>
    </form>
@endsection