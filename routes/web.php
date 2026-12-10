<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategoriaController;
use App\Http\Controllers\Web\InicioController;
use App\Http\Controllers\Web\ProductoController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Productos (las rutas fijas van antes que las que llevan {id})
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/papelera', [ProductoController::class, 'papelera'])->name('productos.papelera');
    Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->whereNumber('id')->name('productos.show');
    Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->whereNumber('id')->name('productos.edit');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->whereNumber('id')->name('productos.update');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->whereNumber('id')->name('productos.destroy');
    Route::post('/productos/{id}/restaurar', [ProductoController::class, 'restaurar'])->whereNumber('id')->name('productos.restaurar');

    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
});
