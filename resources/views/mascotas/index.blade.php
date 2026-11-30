@extends('layouts.app')

@section('titulo', 'Mascotas')

@section('contenido')
    <hgroup>
        <h1>Mascotas</h1>
        <p>{{ $mascotas->count() }} mascotas encontradas</p>
    </hgroup>

    <form method="GET" action="{{ route('mascotas.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Nombre, raza, DNI o apellido del propietario">
            <select name="especie">
                <option value="">Todas las especies</option>
                @foreach ($especies as $esp)
                    <option value="{{ $esp }}" @selected($especie === $esp)>{{ $esp }}</option>
                @endforeach
            </select>
            <select name="estado">
                <option value="activos" @selected($estado === 'activos')>Activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                <option value="todos" @selected($estado === 'todos')>Todos</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>


    <p><a href="{{ route('mascotas.create') }}" role="button">+ Registrar mascota</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especie / Raza</th>
                <th>Sexo</th>
                <th>Nacimiento</th>
                <th>Propietario</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $mascota)
                <tr>
                    <td><strong>{{ $mascota->nombre }}</strong></td>
                    <td>{{ $mascota->especie }}{{ $mascota->raza ? ' · ' . $mascota->raza : '' }}</td>
                    <td>{{ $mascota->sexo === 'H' ? 'Hembra' : 'Macho' }}</td>
                    <td>{{ $mascota->fecha_nacimiento?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        <a href="{{ route('propietarios.show', $mascota->propietario) }}">
                            {{ $mascota->propietario->apellidos }}, {{ $mascota->propietario->nombres }}
                        </a>
                    </td>
                    <td><x-estado :activo="$mascota->activo" /></td>
                    <td><a href="{{ route('mascotas.show', $mascota) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7">No se encontraron mascotas.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection