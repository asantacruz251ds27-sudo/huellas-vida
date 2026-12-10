@extends('layouts.app')

@section('titulo', 'Ficha de ' . $mascota->nombre)

@section('contenido')
    <hgroup>
        <h1>{{ $mascota->nombre }}</h1>
        <p>{{ $mascota->especie }}{{ $mascota->raza ? ' · ' . $mascota->raza : '' }} · <x-estado :activo="$mascota->activo" /></p>
    </hgroup>

    <article>
        <p><strong>Propietario:</strong>
            <a href="{{ route('propietarios.show', $mascota->propietario) }}">
                {{ $mascota->propietario->apellidos }}, {{ $mascota->propietario->nombres }}
            </a> (DNI: {{ $mascota->propietario->dni }})
        </p>
        <p><strong>Sexo:</strong> {{ $mascota->sexo === 'H' ? 'Hembra (H)' : 'Macho (M)' }}</p>
        <p><strong>Fecha de nacimiento:</strong> {{ $mascota->fecha_nacimiento?->format('d/m/Y') ?? '—' }}</p>
    </article>

    <h2>Historial de citas</h2>
    @forelse ($mascota->citas->sortByDesc('fecha_hora') as $cita)
        <p>
            {{ $cita->fecha_hora->format('d/m/Y H:i') }} ·
            Dr(a). {{ $cita->veterinario->apellidos }}, {{ $cita->veterinario->nombres }} ·
            <strong>{{ $cita->estado }}</strong>
        </p>
    @empty
        <p>No tiene citas registradas.</p>
    @endforelse

    <div class="acciones">

        @if (auth()->user()->tieneRol('administrador', 'recepcion'))
            <a href="{{ route('citas.create', ['mascota' => $mascota->id]) }}"
            role="button">Programar cita</a>
        @endif


        <a href="{{ route('mascotas.edit', $mascota) }}" role="button">Editar</a>

        <form method="POST" action="{{ route('mascotas.estado', $mascota) }}" style="margin:0;">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $mascota->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>

        <a href="{{ route('mascotas.index') }}">Volver al listado</a>
    </div>
@endsection