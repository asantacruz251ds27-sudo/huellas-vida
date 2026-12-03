@extends('layouts.app')

@section('titulo', 'Propietarios')

@section('contenido')
    <hgroup>
        <h1>Propietarios</h1>
        <p>{{ $propietarios->total() }} propietarios encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('propietarios.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por DNI o apellidos">
        <button type="submit">Buscar</button>
    </form>

    <p>
        @if (auth()->user()->tieneRol('administrador', 'recepcion'))
            <a href="{{ route('propietarios.create') }}" role="button">+ Registrar propietario</a>
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>DNI</th>
                <th>Apellidos y nombres</th>
                <th>Teléfono</th>
                <th>Mascotas</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($propietarios as $propietario)
                <tr>
                    <td>{{ $propietario->dni }}</td>
                    <td>{{ $propietario->apellidos }}, {{ $propietario->nombres }}</td>
                    <td>{{ $propietario->telefono ?? '—' }}</td>
                    <td>{{ $propietario->mascotas_count }}</td>
                    <td>
                        <a href="{{ route('propietarios.show', $propietario) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No se encontraron propietarios.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $propietarios->links() }}
@endsection