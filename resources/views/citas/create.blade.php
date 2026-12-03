@extends('layouts.app')

@section('titulo', 'Registrar cita')

@section('contenido')
    <h1>Registrar cita</h1>

    <form method="POST" action="{{ route('citas.store') }}">
        @csrf
        @include('citas._form')

        <div class="acciones">
            <button type="submit">Guardar cita</button>
            <a href="{{ route('citas.index') }}" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection