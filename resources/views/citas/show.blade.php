@extends('layouts.app')

@section('titulo', 'Detalle de cita')

@section('contenido')
    <h1>Cita #{{ $cita->id }}</h1>

    <article>
        <p><strong>Mascota:</strong> {{ $cita->mascota->nombre }}</p>
        <p><strong>Propietario:</strong> {{ $cita->mascota->propietario->apellidos ?? '' }}, {{ $cita->mascota->propietario->nombres ?? '' }}</p>
        <p><strong>Veterinario:</strong> {{ $cita->veterinario->apellidos }}, {{ $cita->veterinario->nombres }} ({{ $cita->veterinario->especialidad }})</p>
        <p><strong>Horario:</strong> {{ $cita->fecha_hora->format('d/m/Y H:i') }} — {{ $cita->fecha_hora_fin->format('H:i') }}</p>
        <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
        <p><strong>Estado:</strong> <mark>{{ ucfirst($cita->estado) }}</mark></p>
        @if ($cita->motivo_cancelacion)
            <p><strong>Motivo de cancelación:</strong> {{ $cita->motivo_cancelacion }}</p>
        @endif
    </article>

    <div class="acciones">
        <a href="{{ route('citas.edit', $cita) }}" role="button">Editar cita</a>
        <a href="{{ route('citas.index') }}" class="secondary">Volver al listado</a>
    </div>
@endsection