<?php

use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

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