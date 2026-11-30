<div class="grid">
    <label>DNI
        <input name="dni" maxlength="8" value="{{ old('dni', $veterinario->dni) }}"
               @error('dni') aria-invalid="true" @enderror>
        @error('dni') <small>{{ $message }}</small> @enderror
    </label>
    <label>N° de colegiatura (ej. CMVP-12345)
        <input name="colegiatura" maxlength="11"
               value="{{ old('colegiatura', $veterinario->colegiatura) }}"
               @error('colegiatura') aria-invalid="true" @enderror>
        @error('colegiatura') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombres
        <input name="nombres" value="{{ old('nombres', $veterinario->nombres) }}"
               @error('nombres') aria-invalid="true" @enderror>
        @error('nombres') <small>{{ $message }}</small> @enderror
    </label>
    <label>Apellidos
        <input name="apellidos"
               value="{{ old('apellidos', $veterinario->apellidos) }}"
               @error('apellidos') aria-invalid="true" @enderror>
        @error('apellidos') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Especialidad
        <select name="especialidad"
                @error('especialidad') aria-invalid="true" @enderror>
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Veterinario::ESPECIALIDADES as $esp)
                <option value="{{ $esp }}"
                    @selected(old('especialidad', $veterinario->especialidad) === $esp)>
                    {{ $esp }}</option>
            @endforeach
        </select>
        @error('especialidad') <small>{{ $message }}</small> @enderror
    </label>
    <label>Celular (opcional)
        <input name="telefono" maxlength="9"
               value="{{ old('telefono', $veterinario->telefono) }}"
               @error('telefono') aria-invalid="true" @enderror>
        @error('telefono') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Cuenta de usuario (opcional)
    <select name="user_id" @error('user_id') aria-invalid="true" @enderror>
        <option value="">Sin cuenta</option>
        @foreach ($cuentas as $cuenta)
            <option value="{{ $cuenta->id }}"
                @selected(old('user_id', $veterinario->user_id) == $cuenta->id)>
                {{ $cuenta->name }} ({{ $cuenta->email }})</option>
        @endforeach
    </select>
    @error('user_id') <small>{{ $message }}</small> @enderror
</label>