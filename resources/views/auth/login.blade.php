@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div style="display: flex; align-items: flex-start; justify-content: center; padding: 1.5rem 1rem 2rem; margin-top: -6rem;">
        <article style="width: 100%; max-width: 700px; padding: 2.5rem 2.75rem; margin: 0; background: #181b20; border: 1px solid #2a2e35; border-radius: 14px; box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);">
            
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <img src="{{ asset('img/HUELLAS_&_VIDA-LOGO.png') }}"
                     alt="Logo Huellas & Vida"
                     style="width: 145px; height: 145px; object-fit: contain; margin-top: -12px; margin-bottom: -8px;">
                <div style="font-weight: 700; font-size: 1.1rem; color: #f3f4f6; letter-spacing: 0.3px;">
                    Clínica Veterinaria Huellas &amp; Vida
                </div>

                <hr style="margin: 1.1rem 0; border-color: #2e3235;">

                <h1 style="margin-bottom: 0.25rem; font-size: 1.65rem;">Iniciar sesión</h1>
                <small style="color: #9ca3af;">Ingresa tus credenciales para continuar</small>
            </div>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <label>Correo electrónico
                    <input type="email" name="email" value="{{ old('email') }}"
                           autocomplete="username" autofocus
                           @error('email') aria-invalid="true" @enderror>
                    @error('email') <small style="color: #f87171;">{{ $message }}</small> @enderror
                </label>

                <label>Contraseña
                    <input type="password" name="password"
                           autocomplete="current-password"
                           @error('password') aria-invalid="true" @enderror>
                    @error('password') <small style="color: #f87171;">{{ $message }}</small> @enderror
                </label>

                <label style="margin-bottom: 1rem;">
                    <input type="checkbox" name="recordar" value="1">
                    Mantener la sesión iniciada
                </label>

                <button type="submit" style="width: 100%; margin-top: 0.25rem;">Ingresar</button>
            </form>

        </article>
    </div>
@endsection