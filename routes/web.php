<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategoriaController;
use App\Http\Controllers\Web\CierreCajaController;
use App\Http\Controllers\Web\CompraController;
use App\Http\Controllers\Web\ContrasenaController;
use App\Http\Controllers\Web\FacturaController;
use App\Http\Controllers\Web\InicioController;
use App\Http\Controllers\Web\ProductoController;
use App\Http\Controllers\Web\RegistroController;
use App\Http\Controllers\Web\RequisicionController;
use App\Http\Controllers\Web\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    // Crear cuenta: deja una solicitud pendiente, no da acceso
    Route::get('/registro', [RegistroController::class, 'create'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'store'])->middleware('throttle:registro')->name('registro.store');

    // Recuperar la contraseña con un enlace de un solo uso
    Route::get('/olvide-mi-contrasena', [ContrasenaController::class, 'solicitar'])->name('password.request');
    Route::post('/olvide-mi-contrasena', [ContrasenaController::class, 'enviarEnlace'])
        ->middleware('throttle:contrasena')->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [ContrasenaController::class, 'formulario'])->name('password.reset');
    Route::post('/restablecer-contrasena', [ContrasenaController::class, 'restablecer'])
        ->middleware('throttle:contrasena')->name('password.update');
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

    // Compras
    Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
    Route::get('/compras/papelera', [CompraController::class, 'papelera'])->name('compras.papelera');
    Route::get('/compras/crear', [CompraController::class, 'create'])->name('compras.create');
    Route::post('/compras', [CompraController::class, 'store'])->name('compras.store');
    Route::get('/compras/{id}', [CompraController::class, 'show'])->whereNumber('id')->name('compras.show');
    Route::get('/compras/{id}/editar', [CompraController::class, 'edit'])->whereNumber('id')->name('compras.edit');
    Route::put('/compras/{id}', [CompraController::class, 'update'])->whereNumber('id')->name('compras.update');
    Route::delete('/compras/{id}', [CompraController::class, 'destroy'])->whereNumber('id')->name('compras.destroy');
    Route::post('/compras/{id}/recibir', [CompraController::class, 'recibir'])->whereNumber('id')->name('compras.recibir');
    Route::post('/compras/{id}/restaurar', [CompraController::class, 'restaurar'])->whereNumber('id')->name('compras.restaurar');

    // Requisiciones a la bodega
    Route::get('/requisiciones', [RequisicionController::class, 'index'])->name('requisiciones.index');
    Route::get('/requisiciones/papelera', [RequisicionController::class, 'papelera'])->name('requisiciones.papelera');
    Route::get('/requisiciones/crear', [RequisicionController::class, 'create'])->name('requisiciones.create');
    Route::post('/requisiciones', [RequisicionController::class, 'store'])->name('requisiciones.store');
    Route::get('/requisiciones/{id}', [RequisicionController::class, 'show'])->whereNumber('id')->name('requisiciones.show');
    Route::get('/requisiciones/{id}/editar', [RequisicionController::class, 'edit'])->whereNumber('id')->name('requisiciones.edit');
    Route::put('/requisiciones/{id}', [RequisicionController::class, 'update'])->whereNumber('id')->name('requisiciones.update');
    Route::delete('/requisiciones/{id}', [RequisicionController::class, 'destroy'])->whereNumber('id')->name('requisiciones.destroy');
    Route::post('/requisiciones/{id}/enviar', [RequisicionController::class, 'enviar'])->whereNumber('id')->name('requisiciones.enviar');
    Route::get('/requisiciones/{id}/recibir', [RequisicionController::class, 'formularioRecibir'])->whereNumber('id')->name('requisiciones.recibir.form');
    Route::post('/requisiciones/{id}/recibir', [RequisicionController::class, 'recibir'])->whereNumber('id')->name('requisiciones.recibir');
    Route::post('/requisiciones/{id}/cancelar', [RequisicionController::class, 'cancelar'])->whereNumber('id')->name('requisiciones.cancelar');
    Route::post('/requisiciones/{id}/restaurar', [RequisicionController::class, 'restaurar'])->whereNumber('id')->name('requisiciones.restaurar');

    // Facturación (ventas)
    Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/papelera', [FacturaController::class, 'papelera'])->name('facturas.papelera');
    Route::get('/facturas/crear', [FacturaController::class, 'create'])->name('facturas.create');
    Route::post('/facturas', [FacturaController::class, 'store'])->name('facturas.store');
    Route::get('/facturas/{id}', [FacturaController::class, 'show'])->whereNumber('id')->name('facturas.show');
    Route::get('/facturas/{id}/editar', [FacturaController::class, 'edit'])->whereNumber('id')->name('facturas.edit');
    Route::put('/facturas/{id}', [FacturaController::class, 'update'])->whereNumber('id')->name('facturas.update');
    Route::delete('/facturas/{id}', [FacturaController::class, 'destroy'])->whereNumber('id')->name('facturas.destroy');
    Route::post('/facturas/{id}/anular', [FacturaController::class, 'anular'])->whereNumber('id')->name('facturas.anular');
    Route::post('/facturas/{id}/restaurar', [FacturaController::class, 'restaurar'])->whereNumber('id')->name('facturas.restaurar');

    // Cierre de caja
    Route::get('/cierres-caja', [CierreCajaController::class, 'index'])->name('cierres.index');
    Route::get('/cierres-caja/papelera', [CierreCajaController::class, 'papelera'])->name('cierres.papelera');
    Route::get('/cierres-caja/crear', [CierreCajaController::class, 'create'])->name('cierres.create');
    Route::post('/cierres-caja', [CierreCajaController::class, 'store'])->name('cierres.store');
    Route::get('/cierres-caja/{id}', [CierreCajaController::class, 'show'])->whereNumber('id')->name('cierres.show');
    Route::get('/cierres-caja/{id}/editar', [CierreCajaController::class, 'edit'])->whereNumber('id')->name('cierres.edit');
    Route::put('/cierres-caja/{id}', [CierreCajaController::class, 'update'])->whereNumber('id')->name('cierres.update');
    Route::delete('/cierres-caja/{id}', [CierreCajaController::class, 'destroy'])->whereNumber('id')->name('cierres.destroy');
    Route::get('/cierres-caja/{id}/cerrar', [CierreCajaController::class, 'formularioCerrar'])->whereNumber('id')->name('cierres.cerrar.form');
    Route::post('/cierres-caja/{id}/cerrar', [CierreCajaController::class, 'cerrar'])->whereNumber('id')->name('cierres.cerrar');
    Route::post('/cierres-caja/{id}/restaurar', [CierreCajaController::class, 'restaurar'])->whereNumber('id')->name('cierres.restaurar');

    // Usuarios
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::post('/usuarios/{id}/aprobar', [UsuarioController::class, 'aprobar'])->whereNumber('id')->name('usuarios.aprobar');
    Route::delete('/usuarios/{id}/rechazar', [UsuarioController::class, 'rechazar'])->whereNumber('id')->name('usuarios.rechazar');
});
