@extends('layouts.app')

@section('titulo', 'Ficha del propietario')

@section('contenido')
    <hgroup>
        <h1>{{ $propietario->apellidos }}, {{ $propietario->nombres }}</h1>
        <p>DNI {{ $propietario->dni }}</p>
    </hgroup>

    <article>
        <p><strong>Celular:</strong> {{ $propietario->telefono ?? '—' }}</p>
        <p><strong>Dirección:</strong> {{ $propietario->direccion ?? '—' }}</p>
        <p><strong>Estado:</strong> {{ $propietario->activo ? 'Activo' : 'Inactivo' }}</p>
    </article>

    <h2>Mascotas registradas</h2>
    @forelse ($propietario->mascotas as $mascota)
        <p>• <strong>{{ $mascota->nombre }}</strong> ({{ $mascota->especie }} · {{ $mascota->raza ?? 'Mestizo' }})</p>
    @empty
        <p>Este propietario no tiene mascotas registradas.</p>
    @endforelse

    <h2>Últimas citas</h2>
    @forelse ($citas as $cita)
        <p>
            {{ $cita->fecha_hora->format('d/m/Y H:i') }} ·
            <strong>{{ $cita->mascota->nombre }}</strong> ·
            {{ $cita->veterinario->especialidad }} ·
            {{ $cita->estado }}
        </p>
    @empty
        <p>Este propietario no tiene citas registradas.</p>
    @endforelse

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador', 'recepcion'))
            <a href="{{ route('propietarios.edit', $propietario) }}" role="button">Editar</a>
        @endif
        @if (auth()->user()->tieneRol('administrador'))
            <form method="POST" action="{{ route('propietarios.destroy', $propietario) }}"
                onsubmit="return confirm('¿Eliminar a este propietario?')">
        @csrf
        @method('DELETE')
            <button type="submit" class="secondary">Eliminar</button>
    </form>
@endif
        <a href="{{ route('propietarios.index') }}">Volver al listado</a>
    </div>
@endsection