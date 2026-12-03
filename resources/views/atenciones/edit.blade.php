@extends('layouts.app')

@section('titulo', 'Editar atención')

@section('contenido')
    <h1>Editar atención #{{ $atencion->id }}</h1>

    <form method="POST" action="{{ route('atenciones.update', $atencion) }}">
        @csrf
        @method('PUT')
        @include('atenciones._form')

        <div class="acciones">
            <button type="submit">Actualizar atención</button>
            <a href="{{ route('atenciones.show', $atencion) }}" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection