<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\InicioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
