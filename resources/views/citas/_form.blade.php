<label>Mascota
    <select name="mascota_id" @error('mascota_id') aria-invalid="true" @enderror>
        <option value="">Selecciona…</option>
        @foreach ($mascotas as $m)
            <option value="{{ $m->id }}"
                @selected(old('mascota_id', $cita->mascota_id) == $m->id)>
                {{ $m->nombre }} ({{ $m->especie }}) · Prop: {{ $m->propietario->apellidos }}, {{ $m->propietario->nombres }}
            </option>
        @endforeach
    </select>
    @error('mascota_id') <small>{{ $message }}</small> @enderror
</label>

<label>Veterinario
    <select name="veterinario_id"
            @error('veterinario_id') aria-invalid="true" @enderror>
        <option value="">Selecciona…</option>
        @foreach ($veterinarios as $v)
            <option value="{{ $v->id }}"
                @selected(old('veterinario_id', $cita->veterinario_id) == $v->id)>
                {{ $v->apellidos }}, {{ $v->nombres }} · {{ $v->especialidad }}
            </option>
        @endforeach
    </select>
    @error('veterinario_id') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Fecha
        <input type="date" name="fecha" value="{{ old('fecha', $fecha) }}"
               @error('fecha') aria-invalid="true" @enderror>
        @error('fecha') <small>{{ $message }}</small> @enderror
    </label>
    <label>Hora
        <select name="hora" @error('hora') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach ($turnos as $t)
                <option value="{{ $t }}" @selected(old('hora', $hora) === $t)>
                    {{ $t }}
                </option>
            @endforeach
        </select>
        @error('hora') <small>{{ $message }}</small> @enderror
        @error('fecha_hora') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Motivo de la consulta
    <input name="motivo" maxlength="200" value="{{ old('motivo', $cita->motivo) }}"
           @error('motivo') aria-invalid="true" @enderror>
    @error('motivo') <small>{{ $message }}</small> @enderror
</label>