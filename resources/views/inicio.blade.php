@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <style>
        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.75rem;
            gap: 1rem;
        }
        .dash-header h1 {
            margin-bottom: 0.25rem;
            font-size: 1.85rem;
        }
        .dash-header p {
            margin: 0;
            color: #9ca3af;
        }
        .rol-badge {
            background: rgba(34, 197, 94, 0.14);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.35);
            padding: 0.3rem 0.95rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .modulos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            margin-bottom: 2.25rem;
        }
        .modulo-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #1f2223;
            border: 1px solid #2e3235;
            border-radius: 12px;
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            transition: transform 0.15s ease, border-color 0.15s ease, background 0.15s ease;
        }
        .modulo-card:hover {
            transform: translateY(-2px);
            border-color: #4b5563;
            background: #25292b;
            text-decoration: none;
        }
        .modulo-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .modulo-icono {
            width: 30px;
            height: 30px;
        }
        .modulo-contador {
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1;
            color: #f3f4f6;
            font-variant-numeric: tabular-nums;
        }
        .modulo-card h3 {
            margin: 0 0 0.35rem 0;
            font-size: 1.2rem;
            color: #f3f4f6;
        }
        .modulo-card p {
            margin: 0;
            font-size: 0.92rem;
            color: #9ca3af;
        }
        .modulo-arrow {
            align-self: flex-end;
            color: #9ca3af;
            font-size: 1.1rem;
            margin-top: 0.75rem;
        }
        .accesos-titulo {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: #f3f4f6;
        }
        .accesos-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.1rem;
            margin-bottom: 2.25rem;
        }
        .acceso-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 105px;
            background: #14171a;
            border: 1px solid #2c3035;
            border-radius: 10px;
            padding: 1.15rem 1.25rem;
            text-decoration: none;
            color: #f3f4f6;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .acceso-card:hover {
            border-color: #6b7280;
            background: #1b1f23;
            text-decoration: none;
        }
        .acceso-icono {
            width: 22px;
            height: 22px;
            color: #d1d5db;
            margin-bottom: 0.85rem;
        }
        .acceso-card span {
            font-weight: 600;
            font-size: 1rem;
        }
        @media (max-width: 900px) {
            .modulos-grid { grid-template-columns: repeat(2, 1fr); }
            .accesos-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .modulos-grid, .accesos-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div class="dash-header">
        <div>
            <h1>¡Bienvenido al sistema HUELLAS & VIDA!</h1>
            <p>Gestiona todos los módulos de tu clínica veterinaria.</p>
        </div>
        <span class="rol-badge">{{ auth()->user()->nombreRol() }}</span>
    </div>

    <h2 class="accesos-titulo">Accesos rápidos</h2>
    <div class="accesos-grid">
        @if (auth()->user()->tieneRol('administrador', 'recepcion'))
            <a href="{{ route('propietarios.create') }}" class="acceso-card">
                <svg class="acceso-icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/>
                </svg>
                <span>Nuevo propietario</span>
            </a>

            <a href="{{ route('mascotas.create') }}" class="acceso-card">
                <svg class="acceso-icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="16"/><line x1="8" x2="16" y1="12" y2="12"/>
                </svg>
                <span>Nueva mascota</span>
            </a>

            <a href="{{ route('citas.create') }}" class="acceso-card">
                <svg class="acceso-icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="M10 16h4"/><path d="M12 14v4"/>
                </svg>
                <span>Nueva cita</span>
            </a>
        @endif

        @if (auth()->user()->tieneRol('administrador', 'veterinario'))
            <a href="{{ route('atenciones.create') }}" class="acceso-card">
                <svg class="acceso-icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="12" x2="12" y1="18" y2="12"/><line x1="9" x2="15" y1="15" y2="15"/>
                </svg>
                <span>Nueva atención</span>
            </a>
        @endif
    </div>

    <h2 class="accesos-titulo">Módulos del sistema</h2>
    <div class="modulos-grid">
        <a href="{{ route('propietarios.index') }}" class="modulo-card">
            <div>
                <div class="modulo-top">
                    <svg class="modulo-icono" style="color: #84a96b;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span class="modulo-contador">{{ $conteos['propietarios'] ?? 0 }}</span>
                </div>
                <h3>Propietarios</h3>
                <p>Gestión de clientes</p>
            </div>
            <span class="modulo-arrow">&rarr;</span>
        </a>

        <a href="{{ route('mascotas.index') }}" class="modulo-card">
            <div>
                <div class="modulo-top">
                    <svg class="modulo-icono" style="color: #6ea8ba;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/>
                    </svg>
                    <span class="modulo-contador">{{ $conteos['mascotas'] ?? 0 }}</span>
                </div>
                <h3>Mascotas</h3>
                <p>Registro de pacientes</p>
            </div>
            <span class="modulo-arrow">&rarr;</span>
        </a>

        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('veterinarios.index') }}" class="modulo-card">
                <div>
                    <div class="modulo-top">
                        <svg class="modulo-icono" style="color: #6ea8ba;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/>
                        </svg>
                        <span class="modulo-contador">{{ $conteos['veterinarios'] ?? 0 }}</span>
                    </div>
                    <h3>Veterinarios</h3>
                    <p>Personal médico</p>
                </div>
                <span class="modulo-arrow">&rarr;</span>
            </a>

            <a href="{{ route('usuarios.index') }}" class="modulo-card">
                <div>
                    <div class="modulo-top">
                        <svg class="modulo-icono" style="color: #84a96b;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span class="modulo-contador">{{ $conteos['usuarios'] ?? 0 }}</span>
                    </div>
                    <h3>Usuarios</h3>
                    <p>Cuentas del sistema</p>
                </div>
                <span class="modulo-arrow">&rarr;</span>
            </a>
        @endif

        <a href="{{ route('citas.index') }}" class="modulo-card">
            <div>
                <div class="modulo-top">
                    <svg class="modulo-icono" style="color: #6ea8ba;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/>
                    </svg>
                    <span class="modulo-contador">{{ $conteos['citas'] ?? 0 }}</span>
                </div>
                <h3>Citas</h3>
                <p>Agenda de atención</p>
            </div>
            <span class="modulo-arrow">&rarr;</span>
        </a>

        <a href="{{ route('agenda') }}" class="modulo-card">
            <div>
                <div class="modulo-top">
                    <svg class="modulo-icono" style="color: #84a96b;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span class="modulo-contador">{{ \App\Models\Cita::delDia(today())->where('estado', '!=', 'cancelada')->count() }}</span>
                </div>
                <h3>Agenda del día</h3>
                <p>Turnos por veterinario</p>
            </div>
            <span class="modulo-arrow">&rarr;</span>
        </a>

        <a href="{{ route('atenciones.index') }}" class="modulo-card">
            <div>
                <div class="modulo-top">
                    <svg class="modulo-icono" style="color: #84a96b;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M9 12h6"/><path d="M9 16h6"/>
                    </svg>
                    <span class="modulo-contador">{{ $conteos['atenciones'] ?? 0 }}</span>
                </div>
                <h3>Atenciones</h3>
                <p>Historial clínico</p>
            </div>
            <span class="modulo-arrow">&rarr;</span>
        </a>
    </div>
@endsection