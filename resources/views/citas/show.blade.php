@extends('layouts.app')

@section('titulo', 'Cita')

@section('contenido')
    <h1>Cita del {{ $cita->fecha_hora->format('d/m/Y') }}
        <small>{{ $cita->fecha_hora->format('H:i') }}
               – {{ $cita->fecha_hora_fin->format('H:i') }}</small></h1>

    <p><x-estado-cita :estado="$cita->estado" /></p>

    <dl>
        <dt>Mascota</dt>
        <dd><a href="{{ route('mascotas.show', $cita->mascota) }}">
            {{ $cita->mascota->nombre }} ({{ $cita->mascota->especie }})</a>
            · Propietario: {{ $cita->mascota->propietario->apellidos }}, {{ $cita->mascota->propietario->nombres }}</dd>
        <dt>Veterinario</dt>
        <dd>{{ $cita->veterinario->nombres }} {{ $cita->veterinario->apellidos }}
            · {{ $cita->veterinario->especialidad }}</dd>
        <dt>Motivo</dt>
        <dd>{{ $cita->motivo }}</dd>
    </dl>

    <div class="acciones">
        @can('cambiarEstado', $cita)
            @foreach ($cita->transicionesPermitidas() as $nuevo)
                <form method="POST" action="{{ route('citas.estado', $cita) }}"
                    @if ($nuevo === 'cancelada')
                        onsubmit="return confirm('¿Cancelar esta cita?')"
                    @endif>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="{{ $nuevo }}">
                    <button type="submit"
                        class="{{ $nuevo === 'cancelada' ? 'secondary' : '' }}">
                        {{ \App\Models\Cita::ACCIONES[$nuevo] ?? ucfirst($nuevo) }}
                    </button>
                </form>
            @endforeach
        @endcan

        @if ($cita->esEditable() && auth()->user()->tieneRol('administrador', 'recepcion'))
            <a href="{{ route('citas.edit', $cita) }}" role="button">Editar</a>
        @endif
        <a href="{{ route('citas.index') }}">Volver al listado</a>
    </div>
@endsection