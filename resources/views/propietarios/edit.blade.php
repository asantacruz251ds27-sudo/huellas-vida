@extends('layouts.app')

@section('titulo', 'Editar propietario')

@section('contenido')
    <h1>Editar propietario</h1>

    <form method="POST" novalidate
          action="{{ route('propietarios.update', $propietario) }}">
        @csrf
        @method('PUT')
        @include('propietarios._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('propietarios.show', $propietario) }}">Cancelar</a>
        </div>
    </form>
@endsection