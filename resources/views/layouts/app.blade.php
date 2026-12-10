<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">

    <style>

        .est-pendiente  { background: #fbf4e6; color: #8a5a00; }
        .est-confirmada { background: #e6f2ea; color: #1f6b45; }
        .est-atendida   { background: #e8f0f8; color: #2d5b8a; }
        .est-cancelada  { background: #f6e3e3; color: #b3261e; }

        :root,
        [data-theme="dark"],
        [data-theme="light"] {
            --pico-primary: #7ca84b;
            --pico-primary-background: #6c963e;
            --pico-primary-border: #7ca84b;
            --pico-primary-hover: #8fbd5a;
            --pico-primary-hover-background: #7ca84b;
            --pico-primary-hover-border: #8fbd5a;
            --pico-primary-focus: rgba(124, 168, 75, 0.35);
            --pico-primary-inverse: #ffffff;

            --pico-secondary: #4fa8bd;
            --pico-secondary-background: #3d92a6;
            --pico-secondary-border: #4fa8bd;
            --pico-secondary-hover: #7ec8d9;
            --pico-secondary-hover-background: #4fa8bd;
            --pico-secondary-hover-border: #7ec8d9;
            --pico-secondary-inverse: #ffffff;
        }

        /* Fuerza el verde del logo en todos los botones principales */
        button:not(.secondary):not(.outline),
        [type="submit"]:not(.secondary):not(.outline),
        [type="button"]:not(.secondary):not(.outline),
        [role="button"]:not(.secondary):not(.outline) {
            background-color: #6c963e !important;
            border-color: #7ca84b !important;
            color: #ffffff !important;
        }

        button:not(.secondary):not(.outline):hover,
        [type="submit"]:not(.secondary):not(.outline):hover,
        [type="button"]:not(.secondary):not(.outline):hover,
        [role="button"]:not(.secondary):not(.outline):hover {
            background-color: #7ca84b !important;
            border-color: #8fbd5a !important;
        }

        /* Botones secundarios en tono celeste del logo */
        button.secondary,
        [role="button"].secondary {
            background-color: #3d92a6 !important;
            border-color: #4fa8bd !important;
            color: #ffffff !important;
        }

        button.secondary:hover,
        [role="button"].secondary:hover {
            background-color: #4fa8bd !important;
            border-color: #7ec8d9 !important;
        }

        /* Enlaces de tablas en celeste suave */
        table a {
            color: #7ec8d9 !important;
        }
        table a:hover {
            color: #b8e3ec !important;
        }

        /* Mantiene el título de la marca en blanco y en una sola línea */
        nav a.marca-nav,
        nav a.marca-nav:hover {
            color: #f3f4f6 !important;
            white-space: nowrap;
        }

        /* Evita que el nombre de usuario y rol se partan en 2 líneas */
        header nav small {
            white-space: nowrap;
        }

        /* Estilo de botones tipo píldora para los enlaces de navegación */
        header nav ul.nav-links {
            display: flex;
            gap: 0.45rem;
            align-items: center;
            margin: 0;
        }

        header nav ul.nav-links li {
            padding: 0;
            margin: 0;
        }

        header nav ul.nav-links li a {
            display: inline-block;
            margin: 0 !important;
            padding: 0.38rem 0.75rem !important;
            border-radius: 0.5rem;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background-color: rgba(255, 255, 255, 0.03);
            color: #cbd5e1 !important;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        header nav ul.nav-links li a:hover {
            background-color: rgba(124, 168, 75, 0.16);
            border-color: rgba(124, 168, 75, 0.5);
            color: #ffffff !important;
        }

        /* Estado activo del botón según la ruta actual */
        header nav ul.nav-links li a.activo {
            background-color: #6c963e;
            border-color: #7ca84b;
            color: #ffffff !important;
            font-weight: 600;
        }

        /* Etiquetas de estado (<mark>) */
        mark {
            background-color: rgba(126, 200, 217, 0.2) !important;
            color: #9be0ef !important;
            border: 1px solid rgba(126, 200, 217, 0.45);
            border-radius: 4px;
            padding: 0.15rem 0.45rem;
        }

        /* Flechas de paginación de Laravel */
        nav[role="navigation"] svg {
            width: 1.25rem;
            height: 1.25rem;
            display: inline-block;
            vertical-align: middle;
        }

        nav form   { margin: 0; }
        nav button { margin: 0; padding: .35rem .9rem; }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li>
                    <a href="{{ route('inicio') }}" class="marca-nav" style="text-decoration: none; display: inline-flex; flex-direction: column; align-items: center; justify-content: center; padding: 0; line-height: 1.1;">
    <img src="{{ asset('img/HUELLAS_&_VIDA-LOGO.png') }}" alt="Logo Huellas & Vida" style="width: 160px; height: 160px; max-height: none; object-fit: contain; display: block; margin-top: -16px; margin-bottom: -14px;">
    <strong style="font-size: 1.05rem; letter-spacing: 0.2px;">{{ config('app.name') }}</strong>
</a>
                </li>
            </ul>

            @auth
                <ul class="nav-links">
                    <li><a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">Inicio</a></li>
                    <li><a href="{{ route('propietarios.index') }}" class="{{ request()->routeIs('propietarios.*') ? 'activo' : '' }}">Propietarios</a></li>
                    <li><a href="{{ route('mascotas.index') }}" class="{{ request()->routeIs('mascotas.*') ? 'activo' : '' }}">Mascotas</a></li>
                    @if (auth()->user()->tieneRol('administrador'))
                        <li><a href="{{ route('veterinarios.index') }}" class="{{ request()->routeIs('veterinarios.*') ? 'activo' : '' }}">Veterinarios</a></li>
                        <li><a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'activo' : '' }}">Usuarios</a></li>
                    @endif
                    <li><a href="{{ route('citas.index') }}" class="{{ request()->routeIs('citas.*') ? 'activo' : '' }}">Citas</a></li>
                    <li>
    <a href="{{ route('agenda') }}"
       class="{{ request()->routeIs('agenda*') ? 'activo' : '' }}"
       @if(request()->routeIs('agenda*')) aria-current="page" @endif>
        Agenda
    </a>
</li>
                    <li><a href="{{ route('atenciones.index') }}" class="{{ request()->routeIs('atenciones.*') ? 'activo' : '' }}">Atenciones</a></li>
                </ul>
                <ul>
                    <li><small>{{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif

        @yield('contenido')
    </main>

    <footer class="container" style="text-align: center; margin-top: 2.5rem; padding-bottom: 1.5rem;">
        <small style="color: #9ca3af;">Sistema de Gestión Veterinaria · Huellas &amp; Vida</small>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Detecta cualquier formulario de búsqueda GET en las vistas de listado
        const form = document.querySelector('main form[method="GET"]');
        const tabla = document.querySelector('main table');
        if (!form || !tabla) return;

        const inputs = form.querySelectorAll('input[type="text"], input[type="search"], input:not([type]), input[type="date"], select');
        if (!inputs.length) return;

        let temporizador = null;
        let controlador = null;

        const filtrarEnVivo = () => {
            clearTimeout(temporizador);
            temporizador = setTimeout(async () => {
                if (controlador) controlador.abort();
                controlador = new AbortController();

                const params = new URLSearchParams(new FormData(form));
                // Elimina parámetros vacíos para mantener la URL limpia
                for (const [k, v] of [...params.entries()]) {
                    if (!v.trim()) params.delete(k);
                }

                const query = params.toString();
                const url = form.action + (query ? '?' + query : '');

                try {
                    const respuesta = await fetch(url, {
                        signal: controlador.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const html = await respuesta.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    // 1. Reemplaza el cuerpo de la tabla (o la tabla completa)
                    const nuevaTabla = doc.querySelector('main table');
                    if (nuevaTabla) {
                        tabla.innerHTML = nuevaTabla.innerHTML;
                    }

                    // 2. Actualiza el subtítulo contador (ej. "40 propietarios encontrados")
                    const subtituloActual = document.querySelector('main h1 + p');
                    const subtituloNuevo = doc.querySelector('main h1 + p');
                    if (subtituloActual && subtituloNuevo) {
                        subtituloActual.innerHTML = subtituloNuevo.innerHTML;
                    }

                    // 3. Actualiza la paginación de abajo
                    const navActual = document.querySelector('main nav[role="navigation"]');
                    const navNuevo = doc.querySelector('main nav[role="navigation"]');
                    if (navActual && navNuevo) {
                        navActual.outerHTML = navNuevo.outerHTML;
                    } else if (navActual && !navNuevo) {
                        navActual.innerHTML = '';
                    }

                    // Actualiza la barra de direcciones del navegador sin recargar
                    window.history.replaceState({}, '', url);
                } catch (err) {
                    if (err.name !== 'AbortError') console.error(err);
                }
            }, 250);
        };

        inputs.forEach(campo => {
            campo.addEventListener('input', filtrarEnVivo);
            campo.addEventListener('change', filtrarEnVivo);
        });
    });
    </script>
</body>
</html>