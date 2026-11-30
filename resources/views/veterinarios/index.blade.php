@extends('layouts.app')

@section('titulo', 'Veterinarios')

@section('contenido')
    <hgroup>
        <h1>Veterinarios</h1>
        <p>{{ $veterinarios->total() }} profesionales encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('veterinarios.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Apellido, DNI o colegiatura">
            <select name="especialidad">
                <option value="">Todas las especialidades</option>
                @foreach (\App\Models\Veterinario::ESPECIALIDADES as $esp)
                    <option value="{{ $esp }}"
                        @selected($especialidad === $esp)>{{ $esp }}</option>
                @endforeach
            </select>
            <select name="estado">
                <option value="activos"
                    @selected($estado === 'activos')>Activos</option>
                <option value="inactivos"
                    @selected($estado === 'inactivos')>Inactivos</option>
                <option value="todos"
                    @selected($estado === 'todos')>Todos</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>

    <p><a href="{{ route('veterinarios.create') }}" role="button">
        + Registrar veterinario</a></p>

    <table>
        <thead>
            <tr>
                <th>Colegiatura</th>
                <th>Apellidos y nombres</th>
                <th>Especialidad</th>
                <th>Citas</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($veterinarios as $veterinario)
                <tr>
                    <td>{{ $veterinario->colegiatura }}</td>
                    <td>{{ $veterinario->apellidos }}, {{ $veterinario->nombres }}</td>
                    <td>{{ $veterinario->especialidad }}</td>
                    <td>{{ $veterinario->citas_count }}</td>
                    <td><x-estado :activo="$veterinario->activo" /></td>
                    <td>
                        <a href="{{ route('veterinarios.show', $veterinario) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No se encontraron veterinarios.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $veterinarios->links() }}
@endsection