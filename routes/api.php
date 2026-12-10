<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\CierreCajaController;
use App\Http\Controllers\Api\CompraController;
use App\Http\Controllers\Api\FacturaController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\RequisicionController;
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

    // Requisiciones a la bodega
    Route::get('/requisiciones', [RequisicionController::class, 'index']);
    Route::get('/requisiciones/papelera', [RequisicionController::class, 'papelera']);
    Route::post('/requisiciones', [RequisicionController::class, 'store']);
    Route::get('/requisiciones/{id}', [RequisicionController::class, 'show'])->whereNumber('id');
    Route::put('/requisiciones/{id}', [RequisicionController::class, 'update'])->whereNumber('id');
    Route::delete('/requisiciones/{id}', [RequisicionController::class, 'destroy'])->whereNumber('id');
    Route::post('/requisiciones/{id}/enviar', [RequisicionController::class, 'enviar'])->whereNumber('id');
    Route::post('/requisiciones/{id}/recibir', [RequisicionController::class, 'recibir'])->whereNumber('id');
    Route::post('/requisiciones/{id}/cancelar', [RequisicionController::class, 'cancelar'])->whereNumber('id');
    Route::post('/requisiciones/{id}/restaurar', [RequisicionController::class, 'restaurar'])->whereNumber('id');

    // Facturación (ventas)
    Route::get('/facturas', [FacturaController::class, 'index']);
    Route::get('/facturas/papelera', [FacturaController::class, 'papelera']);
    Route::post('/facturas', [FacturaController::class, 'store']);
    Route::get('/facturas/{id}', [FacturaController::class, 'show'])->whereNumber('id');
    Route::put('/facturas/{id}', [FacturaController::class, 'update'])->whereNumber('id');
    Route::delete('/facturas/{id}', [FacturaController::class, 'destroy'])->whereNumber('id');
    Route::post('/facturas/{id}/anular', [FacturaController::class, 'anular'])->whereNumber('id');
    Route::post('/facturas/{id}/restaurar', [FacturaController::class, 'restaurar'])->whereNumber('id');

    // Cierre de caja
    Route::get('/cierres-caja', [CierreCajaController::class, 'index']);
    Route::get('/cierres-caja/papelera', [CierreCajaController::class, 'papelera']);
    Route::post('/cierres-caja', [CierreCajaController::class, 'store']);
    Route::get('/cierres-caja/{id}', [CierreCajaController::class, 'show'])->whereNumber('id');
    Route::put('/cierres-caja/{id}', [CierreCajaController::class, 'update'])->whereNumber('id');
    Route::delete('/cierres-caja/{id}', [CierreCajaController::class, 'destroy'])->whereNumber('id');
    Route::post('/cierres-caja/{id}/cerrar', [CierreCajaController::class, 'cerrar'])->whereNumber('id');
    Route::post('/cierres-caja/{id}/restaurar', [CierreCajaController::class, 'restaurar'])->whereNumber('id');
});
