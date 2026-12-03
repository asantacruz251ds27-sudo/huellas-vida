<label>
    Mascota
    <select name="mascota_id" required>
        <option value="">Selecciona una mascota...</option>
        @foreach ($mascotas as $mascota)
            <option value="{{ $mascota->id }}" @selected(old('mascota_id', $cita->mascota_id) == $mascota->id)>
                {{ $mascota->nombre }} ({{ $mascota->propietario->apellidos ?? 'Sin propietario' }})
            </option>
        @endforeach
    </select>
    @error('mascota_id') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Veterinario
    <select name="veterinario_id" required>
        <option value="">Selecciona un veterinario...</option>
        @foreach ($veterinarios as $vet)
            <option value="{{ $vet->id }}" @selected(old('veterinario_id', $cita->veterinario_id) == $vet->id)>
                {{ $vet->apellidos }}, {{ $vet->nombres }} — {{ $vet->especialidad }}
            </option>
        @endforeach
    </select>
    @error('veterinario_id') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>
        Inicio de la cita
        <input type="datetime-local" name="fecha_hora"
               value="{{ old('fecha_hora', $cita->fecha_hora?->format('Y-m-d\TH:i')) }}" required>
        @error('fecha_hora') <small style="color: #b3261e;">{{ $message }}</small> @enderror
    </label>

    <label>
        Fin de la cita
        <input type="datetime-local" name="fecha_hora_fin"
               value="{{ old('fecha_hora_fin', $cita->fecha_hora_fin?->format('Y-m-d\TH:i')) }}" required>
        @error('fecha_hora_fin') <small style="color: #b3261e;">{{ $message }}</small> @enderror
    </label>
</div>

<label>
    Motivo de la consulta
    <input type="text" name="motivo" value="{{ old('motivo', $cita->motivo) }}" required>
    @error('motivo') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Estado
    <select name="estado" required>
        @foreach (['pendiente' => 'Pendiente', 'confirmada' => 'Confirmada', 'atendida' => 'Atendida', 'cancelada' => 'Cancelada'] as $clave => $etiqueta)
            <option value="{{ $clave }}" @selected(old('estado', $cita->estado) === $clave)>{{ $etiqueta }}</option>
        @endforeach
    </select>
    @error('estado') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

@if ($cita->exists)
    <label>
        Motivo de cancelación (solo si el estado es Cancelada)
        <input type="text" name="motivo_cancelacion" value="{{ old('motivo_cancelacion', $cita->motivo_cancelacion) }}">
        @error('motivo_cancelacion') <small style="color: #b3261e;">{{ $message }}</small> @enderror
    </label>
@endif