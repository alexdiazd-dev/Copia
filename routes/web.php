<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
/*
|--------------------------------------------------------------------------
| Rutas principales del proyecto D'Nokali / SweetCode
|--------------------------------------------------------------------------
*/

// 🟢 Página principal (vista pública)
Route::get('/inicio', [IndexController::class, 'inicio'])->name('index');
Route::get('/inicio/{id}', [IndexController::class, 'detalleProducto'])->name('index.detalleProducto');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro');
Route::post('/registro', [AuthController::class, 'register'])->name('registro.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===========================================================
// 🧁 RUTAS DE CLIENTE
// ===========================================================
Route::prefix('cliente')->group(function () {
    Route::get('/catalogo', [ClienteController::class, 'catalogo'])->name('cliente.catalogo');
        Route::get('/catalogo/{id}', [ClienteController::class, 'detalleProducto'])->name('cliente.catalogo.detalle');
    Route::get('/personalizados', [ClienteController::class, 'personalizados'])->name('cliente.personalizados');
    Route::get('/pedidos', [ClienteController::class, 'verPedidos'])->name('cliente.pedidos');
    Route::get('/pasarela-pago', [ClienteController::class, 'procesarPago'])->name('cliente.pasarelaPago');

    Route::get('/personalizados/nueva', [ClienteController::class, 'nuevaSolicitud'])->name('cliente.personalizados.nueva');
    Route::post('/personalizados/guardar', [ClienteController::class, 'guardarSolicitud'])->name('cliente.personalizados.guardar');
});

// ===========================================================
// 🍰 RUTAS DE ADMINISTRADOR
// ===========================================================
Route::prefix('admin')->group(function () {
    Route::get('/productos', [AdminController::class, 'productos'])->name('admin.productos');
        Route::get('/productos/agregar', [AdminController::class, 'formAgregarProducto'])->name('admin.productos.agregar');
            Route::post('/productos/store', [AdminController::class, 'storeProducto'])->name('productos.store');
        Route::get('/productos/{id}', [AdminController::class, 'detalleProducto'])->name('admin.productos.detalle');
        Route::get('/productos/{id}/editar', [AdminController::class, 'formEditarProducto'])->name('admin.productos.editar');
        Route::put('/productos/{id}', [AdminController::class, 'updateProducto'])->name('admin.productos.update');
        Route::delete('/productos/{id}', [AdminController::class, 'eliminarProducto'])->name('admin.productos.eliminar');
    Route::get('/pedidos', [AdminController::class, 'pedidos'])->name('admin.pedidos');
    Route::get('/personalizados', [AdminController::class, 'personalizados'])->name('admin.personalizados');
    Route::get('/proveedores', [ProveedorController::class, 'index'])->name('admin.proveedores');
    Route::get('/proveedores/crear', [ProveedorController::class, 'create'])->name('admin.proveedores.create');
    Route::post('/proveedores', [ProveedorController::class, 'store'])->name('admin.proveedores.store');
    Route::get('/proveedores/{proveedor}/editar', [ProveedorController::class, 'edit'])->name('admin.proveedores.edit');
    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('admin.proveedores.update');
    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('admin.proveedores.destroy');
    Route::get('/categorias', [AdminController::class, 'categorias'])->name('admin.categorias');
    Route::delete('/productos/{id}', [AdminController::class, 'eliminarProducto'])->name('admin.productos.eliminar');


});
