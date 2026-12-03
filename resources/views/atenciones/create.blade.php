@extends('layouts.app')

@section('titulo', 'Registrar atención')

@section('contenido')
    <h1>Registrar atención clínica</h1>

    <form method="POST" action="{{ route('atenciones.store') }}">
        @csrf
        @include('atenciones._form')

        <div class="acciones">
            <button type="submit">Guardar atención</button>
            <a href="{{ route('atenciones.index') }}" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection