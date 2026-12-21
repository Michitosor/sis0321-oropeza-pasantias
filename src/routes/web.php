<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PracticanteController;

Route::get('/practicantes/crear', [PracticanteController::class, 'create'])->name('practicantes.create');

Route::post('/practicantes', [PracticanteController::class, 'store'])->name('practicantes.store');

use App\Http\Controllers\RegistroHoraController;

Route::get('/registro-horas/crear', [RegistroHoraController::class, 'create'])->name('registro-horas.create');

Route::post('/registro-horas', [RegistroHoraController::class, 'store'])->name('registro-horas.store');

Route::get('/registro-horas/descuento', [RegistroHoraController::class, 'createDescuento'])->name('registro-horas.descuento.create');
    
Route::post('/registro-horas/descuento', [RegistroHoraController::class, 'storeDescuento'])->name('registro-horas.descuento.store');

Route::get('/practicantes', [PracticanteController::class, 'index'])->name('practicantes.index');