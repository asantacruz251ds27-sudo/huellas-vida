@if (! $atencion->exists)
    <label>
        Cita a atender
        <select name="cita_id" required>
            <option value="">Selecciona una cita pendiente o confirmada...</option>
            @foreach ($citas as $cita)
                <option value="{{ $cita->id }}" @selected(old('cita_id', $atencion->cita_id) == $cita->id)>
                    {{ $cita->fecha_hora->format('d/m/Y H:i') }} — {{ $cita->mascota->nombre }} (Dr. {{ $cita->veterinario->apellidos }})
                </option>
            @endforeach
        </select>
        @error('cita_id') <small style="color: #b3261e;">{{ $message }}</small> @enderror
    </label>
@else
    <article>
        <strong>Cita #{{ $atencion->cita->id }}:</strong>
        {{ $atencion->cita->mascota->nombre }} — Dr. {{ $atencion->cita->veterinario->apellidos }}
        ({{ $atencion->cita->fecha_hora->format('d/m/Y H:i') }})
    </article>
@endif

<label>
    Diagnóstico
    <textarea name="diagnostico" rows="3" required>{{ old('diagnostico', $atencion->diagnostico) }}</textarea>
    @error('diagnostico') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Tratamiento indicado
    <textarea name="tratamiento" rows="3" required>{{ old('tratamiento', $atencion->tratamiento) }}</textarea>
    @error('tratamiento') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Observaciones adicionales
    <textarea name="observaciones" rows="2">{{ old('observaciones', $atencion->observaciones) }}</textarea>
    @error('observaciones') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>