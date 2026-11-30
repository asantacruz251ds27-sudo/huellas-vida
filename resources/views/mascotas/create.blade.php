@extends('layouts.app')

@section('titulo', 'Registrar mascota')

@section('contenido')
    <h1>Registrar mascota</h1>

    <form method="POST" action="{{ route('mascotas.store') }}">
        @csrf
        @include('mascotas._form')
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('mascotas.index') }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection