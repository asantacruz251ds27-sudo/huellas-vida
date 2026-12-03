@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div style="min-height: calc(100vh - 150px); display: flex; align-items: center; justify-content: center;">
        <article style="width: 100%; max-width: 460px; padding: 2.5rem 2rem; margin: 0;">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <img src="{{ asset('img/huellas_vida.jpg') }}"
                     alt="Logo Huellas & Vida"
                     style="width: 110px; height: 110px; object-fit: cover; border-radius: 50%; margin-bottom: 0.75rem;">
                <h1 style="margin-bottom: 0.25rem; font-size: 1.75rem;">Iniciar sesión</h1>
                <small>Clínica Veterinaria Huellas &amp; Vida</small>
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

                <label>
                    <input type="checkbox" name="recordar" value="1">
                    Mantener la sesión iniciada
                </label>

                <button type="submit" style="width: 100%; margin-top: 0.5rem;">Ingresar</button>
            </form>
        </article>
    </div>
@endsection