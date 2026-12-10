@extends('layouts.app')

@section('titulo', 'Citas')

@section('contenido')
    <h1>Citas</h1>

    <form method="GET" action="{{ route('citas.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>
        @unless (auth()->user()->tieneRol('veterinario'))
            <label>Veterinario
                <select name="veterinario">
                    <option value="">Todos</option>
                    @foreach ($veterinarios as $v)
                        <option value="{{ $v->id }}"
                            @selected(request('veterinario') == $v->id)>
                            {{ $v->apellidos }} · {{ $v->especialidad }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endunless
        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                @foreach (\App\Models\Cita::ESTADOS as $e)
                    <option value="{{ $e }}" @selected(request('estado') === $e)>
                        {{ ucfirst($e) }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>Mascota / Propietario
            <input type="search" name="buscar" placeholder="Mascota, apellido o DNI"
                   value="{{ request('buscar') }}">
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('citas.index', ['fecha' => today()->toDateString()]) }}">Citas de hoy</a>
        <a href="{{ route('citas.index') }}">Quitar filtros</a>
        @if (auth()->user()->tieneRol('administrador', 'recepcion'))
            <a href="{{ route('citas.create') }}" role="button">+ Programar cita</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Mascota y Propietario</th>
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
                <td>
                    <strong>{{ $cita->mascota->nombre }}</strong><br>
                    <small>{{ $cita->mascota->propietario->apellidos }}, {{ $cita->mascota->propietario->nombres }}</small>
                </td>
                <td>{{ $cita->veterinario->apellidos }}
                    <small>{{ $cita->veterinario->especialidad }}</small></td>
                <td>{{ $cita->motivo }}</td>
                <td><x-estado-cita :estado="$cita->estado" /></td>
                <td><a href="{{ route('citas.show', $cita) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No hay citas con esos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $citas->links() }}
@endsection