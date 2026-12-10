@extends('layouts.app')

@section('titulo', 'Ficha del veterinario')

@section('contenido')
    <hgroup>
        <h1>{{ $veterinario->apellidos }}, {{ $veterinario->nombres }}</h1>
        <p>{{ $veterinario->especialidad }} · <x-estado :activo="$veterinario->activo" /></p>
    </hgroup>

    <article>
        <p><strong>DNI:</strong> {{ $veterinario->dni }}</p>
        <p><strong>N° de colegiatura:</strong> {{ $veterinario->colegiatura }}</p>
        <p><strong>Celular:</strong> {{ $veterinario->telefono ?? '—' }}</p>
        <p><strong>Cuenta de usuario:</strong> {{ $veterinario->user?->email ?? 'Sin cuenta vinculada' }}</p>
    </article>

    <h2>Próximas citas</h2>
    @forelse ($proximas as $cita)
        <p>
            {{ $cita->fecha_hora->format('d/m/Y H:i') }} ·
            <strong>{{ $cita->mascota->nombre }}</strong>
            ({{ $cita->mascota->propietario->apellidos }}, {{ $cita->mascota->propietario->nombres }}) ·
            {{ $cita->estado }}
        </p>
    @empty
        <p>No tiene citas próximas.</p>
    @endforelse

    <div class="acciones">
        <a href="{{ route('veterinarios.edit', $veterinario) }}" role="button">Editar</a>
        <form method="POST" action="{{ route('veterinarios.estado', $veterinario) }}"
              onsubmit="return confirm('¿Cambiar el estado de este veterinario?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $veterinario->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>
        <a href="{{ route('veterinarios.index') }}">Volver al listado</a>

        <a href="{{ route('agenda', ['veterinario' => $veterinario->id]) }}"
            role="button">Ver agenda</a>
    
    </div>
@endsection