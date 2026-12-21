<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PracticanteController;

Route::get('/practicantes/crear', [PracticanteController::class, 'create'])->name('practicantes.create');

Route::post('/practicantes', [PracticanteController::class, 'store'])->name('practicantes.store');

use App\Http\Controllers\RegistroHoraController;

// Mostrar formulario de carga de horas (GET)
Route::get('/registro-horas/crear', [RegistroHoraController::class, 'create'])->name('registro-horas.create');

// Guardar el registro de horas (POST)
Route::post('/registro-horas', [RegistroHoraController::class, 'store'])->name('registro-horas.store');