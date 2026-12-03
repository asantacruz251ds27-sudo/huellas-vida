<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">

<style>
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

        /* Botones secundarios (como "Veterinarios" en el inicio) en tono celeste del logo */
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

        /* Enlaces del menú superior y de tablas en celeste suave */
        nav a,
        table a {
            color: #7ec8d9 !important;
        }
        nav a:hover,
        table a:hover {
            color: #b8e3ec !important;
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
            <ul><li><strong>{{ config('app.name') }}</strong></li></ul>

            @auth
                <ul>
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('propietarios.index') }}">Propietarios</a></li>
                    <li><a href="{{ route('mascotas.index') }}">Mascotas</a></li>
                    @if (auth()->user()->tieneRol('administrador'))
                        <li><a href="{{ route('veterinarios.index') }}">Veterinarios</a></li>
                        <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                    @endif
                    <li><a href="{{ route('citas.index') }}">Citas</a></li>
                    <li><a href="{{ route('atenciones.index') }}">Atenciones</a></li>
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

    <footer class="container">
        <small>DSI406 · Tecnología Backend · IES Túpac Amaru</small>
    </footer>
</body>
</html>