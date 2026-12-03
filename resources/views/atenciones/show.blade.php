@extends('layouts.app')

@section('titulo', 'Detalle de atención')

@section('contenido')
    <h1>Atención clínica #{{ $atencion->id }}</h1>

    <article>
        <p><strong>Mascota:</strong> {{ $atencion->cita->mascota->nombre }}</p>
        <p><strong>Propietario:</strong> {{ $atencion->cita->mascota->propietario->apellidos ?? '' }}, {{ $atencion->cita->mascota->propietario->nombres ?? '' }}</p>
        <p><strong>Veterinario:</strong> {{ $atencion->cita->veterinario->apellidos }}, {{ $atencion->cita->veterinario->nombres }}</p>
        <p><strong>Fecha de cita:</strong> {{ $atencion->cita->fecha_hora->format('d/m/Y H:i') }}</p>
        <hr>
        <p><strong>Diagnóstico:</strong><br>{{ $atencion->diagnostico }}</p>
        <p><strong>Tratamiento:</strong><br>{{ $atencion->tratamiento }}</p>
        @if ($atencion->observaciones)
            <p><strong>Observaciones:</strong><br>{{ $atencion->observaciones }}</p>
        @endif
    </article>

    <div class="acciones">
        <a href="{{ route('atenciones.edit', $atencion) }}" role="button">Editar atención</a>
        <a href="{{ route('atenciones.index') }}" class="secondary">Volver al listado</a>
    </div>
@endsection