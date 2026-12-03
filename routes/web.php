<?php

use App\Http\Controllers\AtencionController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::resource('propietarios', PropietarioController::class);
    Route::resource('mascotas', MascotaController::class);

    Route::resource('veterinarios', VeterinarioController::class)
        ->except(['destroy']);
    Route::patch('veterinarios/{veterinario}/estado', [VeterinarioController::class, 'cambiarEstado'])
        ->name('veterinarios.estado');

    Route::resource('citas', CitaController::class)
        ->except(['destroy']);

    Route::resource('atenciones', AtencionController::class)
        ->parameters(['atenciones' => 'atencion'])
        ->except(['destroy']);
});