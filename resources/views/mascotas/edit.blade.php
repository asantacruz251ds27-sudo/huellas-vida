@extends('layouts.app')

@section('titulo', 'Editar mascota')

@section('contenido')
    <h1>Editar mascota: {{ $mascota->nombre }}</h1>

    <form method="POST" action="{{ route('mascotas.update', $mascota) }}">
        @csrf
        @method('PUT')
        @include('mascotas._form')
        <div class="acciones">
            <button type="submit">Actualizar</button>
            <a href="{{ route('mascotas.show', $mascota) }}" role="button" class="secondary">Cancelar</a>
        </div>
    </form>
@endsection