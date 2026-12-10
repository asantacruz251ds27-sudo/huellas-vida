@extends('layouts.app')

@section('titulo', 'Agenda')

@section('contenido')
    <h1>Agenda del día</h1>

    <form method="GET" action="{{ route('agenda') }}" class="grid">
        @unless ($esVeterinario)
            <label>Veterinario
                <select name="veterinario" onchange="this.form.submit()">
                    @foreach ($veterinarios as $v)
                        <option value="{{ $v->id }}"
                            @selected($v->id === $veterinario->id)>
                            {{ $v->apellidos }} · {{ $v->especialidad }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endunless
        <label>Fecha
            <input type="date" name="fecha" value="{{ $dia->toDateString() }}"
                   onchange="this.form.submit()">
        </label>
    </form>

    <div class="acciones">
        <a href="{{ route('agenda', ['veterinario' => $veterinario->id, 'fecha' => $anterior->toDateString()]) }}">← Día anterior</a>
        <strong>{{ $dia->copy()->locale('es')->translatedFormat('l d') }}
            de {{ $dia->copy()->locale('es')->translatedFormat('F') }}
            de {{ $dia->year }}</strong>
        <a href="{{ route('agenda', ['veterinario' => $veterinario->id, 'fecha' => $siguiente->toDateString()]) }}">Día siguiente →</a>
    </div>

    <h2>{{ $veterinario->nombres }} {{ $veterinario->apellidos }}
        <small>{{ $veterinario->especialidad }}</small></h2>
    <p>{{ $citas->count() }} citas · {{ count($turnos) - $citas->count() }} turnos libres</p>

    <table>
        <thead>
            <tr>
                <th>Hora</th>
                <th>Mascota y Propietario</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach ($turnos as $turno)
            @php $cita = $citas->get($turno); @endphp
            <tr>
                <td><strong>{{ $turno }}</strong></td>
                @if ($cita)
                    <td>
                        <strong>{{ $cita->mascota->nombre }}</strong><br>
                        <small>{{ $cita->mascota->propietario->apellidos }}, {{ $cita->mascota->propietario->nombres }}</small>
                    </td>
                    <td>{{ $cita->motivo }}</td>
                    <td><x-estado-cita :estado="$cita->estado" /></td>
                    <td><a href="{{ route('citas.show', $cita) }}">Ver</a></td>
                @else
                    <td colspan="3"><em>Libre</em></td>
                    <td>
                        @if (auth()->user()->tieneRol('administrador', 'recepcion')
                             && $dia->copy()->setTimeFromTimeString($turno)->isFuture())
                            <a href="{{ route('citas.create', [
                                'veterinario' => $veterinario->id,
                                'fecha'       => $dia->toDateString(),
                                'hora'        => $turno]) }}">Programar</a>
                        @endif
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection