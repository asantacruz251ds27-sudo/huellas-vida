<?php

use App\Http\Controllers\SesionController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\AtencionController;

Route::resource('citas', CitaController::class)->except(['destroy']);
Route::patch('citas/{cita}/estado', [CitaController::class, 'cambiarEstado'])->name('citas.estado');

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('propietarios', PropietarioController::class);

Route::resource('veterinarios', VeterinarioController::class)
    ->except(['destroy']);

Route::patch('veterinarios/{veterinario}/estado', [VeterinarioController::class, 'cambiarEstado'])
    ->name('veterinarios.estado');

Route::resource('mascotas', MascotaController::class)->except(['destroy']);
Route::patch('mascotas/{mascota}/estado', [MascotaController::class, 'cambiarEstado'])
    ->name('mascotas.estado');

Route::resource('atenciones', AtencionController::class)
    ->parameters(['atenciones' => 'atencion'])
    ->except(['destroy']);

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');