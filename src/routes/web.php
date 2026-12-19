<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PracticanteController;

Route::get('/practicantes/crear', [PracticanteController::class, 'create'])->name('practicantes.create');

Route::post('/practicantes', [PracticanteController::class, 'store'])->name('practicantes.store');
