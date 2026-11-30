@php
    $propietarioSeleccionado = $propietarios->firstWhere(
        'id',
        old('propietario_id', $mascota->propietario_id ?? $propietarioId ?? '')
    );
    $textoInicial = $propietarioSeleccionado
        ? "{$propietarioSeleccionado->apellidos}, {$propietarioSeleccionado->nombres} (DNI: {$propietarioSeleccionado->dni})"
        : '';

    $listaPropietarios = $propietarios->map(function ($p) {
        return [
            'id'    => $p->id,
            'dni'   => $p->dni,
            'texto' => "{$p->apellidos}, {$p->nombres} (DNI: {$p->dni})",
        ];
    })->values();
@endphp

<div style="position: relative; margin-bottom: 1rem;">
    <label for="buscador-propietario">Propietario</label>
    <input type="hidden" name="propietario_id" id="propietario_id"
           value="{{ old('propietario_id', $mascota->propietario_id ?? $propietarioId ?? '') }}">

    <input type="search" id="buscador-propietario"
           value="{{ $textoInicial }}"
           placeholder="Escribe DNI (ej. 392...) o apellido del propietario..."
           autocomplete="off" required>

    <ul id="lista-propietarios" style="
        display: none;
        position: absolute;
        z-index: 1000;
        width: 100%;
        max-height: 220px;
        overflow-y: auto;
        margin: 0;
        padding: 0;
        list-style: none;
        background: #18232c;
        border: 1px solid #374956;
        border-radius: 6px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    "></ul>

    @error('propietario_id') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="grid">
    <label>
        Nombre de la mascota
        <input type="text" name="nombre" value="{{ old('nombre', $mascota->nombre ?? '') }}" maxlength="80" required>
        @error('nombre') <small class="error">{{ $message }}</small> @enderror
    </label>

    <label>
        Especie
        <input type="text" name="especie" list="lista-especies"
               value="{{ old('especie', $mascota->especie ?? '') }}" maxlength="50" required
               placeholder="Perro, Gato, Conejo, Ave...">
        <datalist id="lista-especies">
            <option value="Perro">
            <option value="Gato">
            <option value="Conejo">
            <option value="Ave">
            <option value="Hámster">
        </datalist>
        @error('especie') <small class="error">{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>
        Raza (opcional)
        <input type="text" name="raza" value="{{ old('raza', $mascota->raza ?? '') }}" maxlength="80">
        @error('raza') <small class="error">{{ $message }}</small> @enderror
    </label>

    <label>
        Sexo
        <select name="sexo" required>
            <option value="H" @selected(old('sexo', $mascota->sexo ?? '') === 'H')>Hembra (H)</option>
            <option value="M" @selected(old('sexo', $mascota->sexo ?? '') === 'M')>Macho (M)</option>
        </select>
        @error('sexo') <small class="error">{{ $message }}</small> @enderror
    </label>

    <label>
        Fecha de nacimiento (opcional)
        <input type="date" name="fecha_nacimiento"
               value="{{ old('fecha_nacimiento', isset($mascota) ? $mascota->fecha_nacimiento?->format('Y-m-d') : '') }}"
               max="{{ date('Y-m-d') }}">
        @error('fecha_nacimiento') <small class="error">{{ $message }}</small> @enderror
    </label>
</div>

<script>
    const propietarios = {{ Illuminate\Support\Js::from($listaPropietarios) }};

    const inputBuscar = document.getElementById('buscador-propietario');
    const inputHidden = document.getElementById('propietario_id');
    const lista       = document.getElementById('lista-propietarios');

    function mostrarSugerencias(termino) {
        const q = termino.toLowerCase().trim();
        lista.innerHTML = '';

        if (q === '') {
            lista.style.display = 'none';
            return;
        }

        const esNumero = /^\d+$/.test(q);
        const coincidencias = propietarios.filter(p =>
            esNumero ? p.dni.startsWith(q) : p.texto.toLowerCase().includes(q)
        ).slice(0, 8);

        if (coincidencias.length === 0) {
            const li = document.createElement('li');
            li.textContent = 'No se encontraron propietarios';
            li.style.cssText = 'padding: 0.6rem 0.9rem; color: #8899a6;';
            lista.appendChild(li);
        } else {
            coincidencias.forEach(p => {
                const li = document.createElement('li');
                li.textContent = p.texto;
                li.style.cssText = 'padding: 0.6rem 0.9rem; cursor: pointer; border-bottom: 1px solid #24333e;';
                li.addEventListener('mouseenter', () => li.style.background = '#24333e');
                li.addEventListener('mouseleave', () => li.style.background = 'transparent');
                li.addEventListener('mousedown', () => {
                    inputBuscar.value = p.texto;
                    inputHidden.value = p.id;
                    lista.style.display = 'none';
                });
                lista.appendChild(li);
            });
        }

        lista.style.display = 'block';
    }

    inputBuscar.addEventListener('input', () => {
        inputHidden.value = '';
        mostrarSugerencias(inputBuscar.value);
    });

    inputBuscar.addEventListener('focus', () => {
        if (!inputHidden.value && inputBuscar.value.trim() !== '') {
            mostrarSugerencias(inputBuscar.value);
        }
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#buscador-propietario') && !e.target.closest('#lista-propietarios')) {
            lista.style.display = 'none';
        }
    });
</script>