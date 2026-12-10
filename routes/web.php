<?php

use App\Http\Controllers\AtencionController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;


use App\Models\Atencion;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
use App\Models\Veterinario;

use App\Http\Controllers\AgendaController;


Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});



Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $conteos = [
            'propietarios' => Propietario::count(),
            'mascotas'     => Mascota::count(),
            'veterinarios' => Veterinario::count(),
            'usuarios'     => User::count(),
            'citas'        => Cita::count(),
            'atenciones'   => Atencion::count(),
        ];

        return view('inicio', compact('conteos'));
    })->name('inicio');



    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Solo administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('propietarios', PropietarioController::class)
            ->only(['destroy']);
        Route::resource('mascotas', MascotaController::class)
            ->only(['destroy']);

        Route::resource('veterinarios', VeterinarioController::class)
            ->except(['destroy']);
        Route::patch('veterinarios/{veterinario}/estado', [VeterinarioController::class, 'cambiarEstado'])
            ->name('veterinarios.estado');
    });

    // Administrador y recepción
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::resource('propietarios', PropietarioController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::resource('mascotas', MascotaController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::resource('citas', CitaController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);

        
    });

    // Administrador y veterinario
    Route::middleware('rol:administrador,veterinario')->group(function () {
        Route::resource('atenciones', AtencionController::class)
            ->parameters(['atenciones' => 'atencion'])
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario con sesión (lectura — siempre va al final)
    Route::resource('propietarios', PropietarioController::class)
        ->only(['index', 'show']);
    Route::resource('mascotas', MascotaController::class)
        ->only(['index', 'show']);
    Route::patch('citas/{cita}/estado', [CitaController::class, 'cambiarEstado'])
        ->name('citas.estado');
    Route::resource('citas', CitaController::class)
        ->only(['index', 'show']);
    Route::resource('atenciones', AtencionController::class)
        ->parameters(['atenciones' => 'atencion'])
        ->only(['index', 'show']);
    
    Route::get('agenda', [AgendaController::class, 'index'])->name('agenda');
    
});