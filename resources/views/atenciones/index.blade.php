@extends('layouts.app')

@section('titulo', 'Atenciones')

@section('contenido')
    <h1>Atenciones clínicas</h1>
    <p>{{ $atenciones->total() }} atenciones registradas</p>

    <form method="GET" action="{{ route('atenciones.index') }}" class="grid">
        <input type="search" name="buscar" placeholder="Mascota, veterinario o diagnóstico" value="{{ request('buscar') }}">
        <input type="date" name="fecha" value="{{ request('fecha') }}">
        <button type="submit">Filtrar</button>
    </form>

    <p><a href="{{ route('atenciones.create') }}" role="button">+ Registrar atención</a></p>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Mascota</th>
                <th>Veterinario</th>
                <th>Diagnóstico</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($atenciones as $atencion)
                <tr>
                    <td>{{ $atencion->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $atencion->cita->mascota->nombre }}</td>
                    <td>{{ $atencion->cita->veterinario->apellidos }}, {{ $atencion->cita->veterinario->nombres }}</td>
                    <td>{{ Str::limit($atencion->diagnostico, 50) }}</td>
                    <td><a href="{{ route('atenciones.show', $atencion) }}">Ver</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No se encontraron atenciones registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $atenciones->links() }}
@endsection