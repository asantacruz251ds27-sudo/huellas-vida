@extends('layouts.app')

@section('titulo', 'Editar cita')

@section('contenido')
    <h1>Editar cita #{{ $cita->id }}</h1>

    <form method="POST" action="{{ route('citas.update', $cita) }}">
        @csrf
        @method('PUT')
        @include('citas._form')

        <div class="acciones">
            <button type="submit">Actualizar cita</button>
            <a href="{{ route('citas.show', $cita) }}" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection