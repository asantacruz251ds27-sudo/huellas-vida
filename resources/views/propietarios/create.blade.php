@extends('layouts.app')

@section('titulo', 'Registrar propietario')

@section('contenido')
    <h1>Registrar propietario</h1>

    <form method="POST" action="{{ route('propietarios.store') }}" novalidate>
        @csrf
        @include('propietarios._form')

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('propietarios.index') }}">Cancelar</a>
        </div>
    </form>
@endsection