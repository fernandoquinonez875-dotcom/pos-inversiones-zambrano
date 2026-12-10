<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\CompraController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/categorias', [CategoriaController::class, 'index']);
    Route::post('/categorias', [CategoriaController::class, 'store']);

    // Productos (la papelera va antes que {id})
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::get('/productos/papelera', [ProductoController::class, 'papelera']);
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->whereNumber('id');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->whereNumber('id');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->whereNumber('id');
    Route::post('/productos/{id}/restaurar', [ProductoController::class, 'restaurar'])->whereNumber('id');

    // Compras
    Route::get('/compras', [CompraController::class, 'index']);
    Route::get('/compras/papelera', [CompraController::class, 'papelera']);
    Route::post('/compras', [CompraController::class, 'store']);
    Route::get('/compras/{id}', [CompraController::class, 'show'])->whereNumber('id');
    Route::put('/compras/{id}', [CompraController::class, 'update'])->whereNumber('id');
    Route::delete('/compras/{id}', [CompraController::class, 'destroy'])->whereNumber('id');
    Route::post('/compras/{id}/recibir', [CompraController::class, 'recibir'])->whereNumber('id');
    Route::post('/compras/{id}/restaurar', [CompraController::class, 'restaurar'])->whereNumber('id');
});
