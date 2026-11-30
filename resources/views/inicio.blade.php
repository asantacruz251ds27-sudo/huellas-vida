@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <article style="text-align: center; padding: 2rem 1rem;">
        <img src="{{ asset('img/huellas_vida.jpg') }}"
             alt="Logo Huellas & Vida Clínica Veterinaria"
             style="width: 180px; height: 180px; object-fit: cover; border-radius: 50%; margin-bottom: 1.25rem; box-shadow: 0 4px 16px rgba(0,0,0,0.4);">

        <h1>Sistema de Gestión de Citas e Historial Clínico — Huellas & Vida</h1>
        <p>Proyecto base funcionando con Laravel {{ app()->version() }} · Base de datos conectada: <strong>{{ config('database.connections.' . config('database.default') . '.database') }}</strong></p>

        <div class="acciones" style="justify-content: center; margin-top: 1.5rem;">
            <a href="{{ route('propietarios.index') }}" role="button">Propietarios</a>
            <a href="{{ route('veterinarios.index') }}" role="button" class="secondary">Veterinarios</a>
        </div>
    </article>
@endsection