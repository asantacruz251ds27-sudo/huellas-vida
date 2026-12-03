@extends('layouts.app')

@section('titulo', 'Citas')

@section('contenido')
    <h1>Citas</h1>
    <p>{{ $citas->total() }} citas encontradas</p>

    <form method="GET" action="{{ route('citas.index') }}" class="grid">
        <input type="search" name="buscar" placeholder="Mascota, veterinario o motivo" value="{{ request('buscar') }}">

        <select name="estado">
            <option value="">Todos los estados</option>
            @foreach (['pendiente' => 'Pendiente', 'confirmada' => 'Confirmada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'] as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(request('estado') === $clave)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <input type="date" name="fecha" value="{{ request('fecha') }}">

        <button type="submit">Filtrar</button>
    </form>

    <p><a href="{{ route('citas.create') }}" role="button">+ Registrar cita</a></p>

    <table>
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Mascota</th>
                <th>Veterinario</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                <tr>
                    <td>{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
                    <td>{{ $cita->mascota->nombre }}</td>
                    <td>{{ $cita->veterinario->apellidos }}, {{ $cita->veterinario->nombres }}</td>
                    <td>{{ $cita->motivo }}</td>
                    <td><mark>{{ ucfirst($cita->estado) }}</mark></td>
                    <td><a href="{{ route('citas.show', $cita) }}">Ver</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No se encontraron citas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $citas->links() }}
@endsection