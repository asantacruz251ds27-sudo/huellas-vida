@extends('layouts.app')

@section('titulo', 'Editar veterinario')

@section('contenido')
    <h1>Editar veterinario</h1>

    <form method="POST" novalidate action="{{ route('veterinarios.update', $veterinario) }}">
        @csrf
        @method('PUT')
        @include('veterinarios._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('veterinarios.show', $veterinario) }}">Cancelar</a>
        </div>
    </form>
@endsection