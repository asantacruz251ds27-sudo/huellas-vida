<?php

use App\Http\Controllers\PropietarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('propietarios', PropietarioController::class);