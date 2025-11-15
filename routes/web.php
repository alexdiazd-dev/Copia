<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PasarelaController;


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
        Route::get('/personalizados/nueva', [ClienteController::class, 'nuevaSolicitud'])->name('cliente.personalizados.nueva');
        Route::post('/personalizados/guardar', [ClienteController::class, 'guardarSolicitud'])->name('cliente.personalizados.guardar');
    Route::get('/pedidos', [ClienteController::class, 'verPedidos'])->name('cliente.pedidos');
        Route::get('/cliente/pedidos/{id}', [ClienteController::class, 'detallesPedidos'])->name('cliente.pedidos.detalles');
    Route::get('/pasarela-pago', [ClienteController::class, 'procesarPago'])->name('cliente.pasarelaPago');

    
    //  RUTAS DEL CARRITO DE COMPRAS (CLIENTE)

    Route::get('/carrito/obtener', [CarritoController::class, 'obtenerCarrito'])->name('carrito.obtener');
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::post('/carrito/actualizar/{id}', [CarritoController::class, 'actualizarCantidad'])->name('carrito.actualizar');
    Route::post('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

    // Route::get('/pasarela/prueba', function () {
    // return view('cliente.pasarela.test');})->name('cliente.pasarela.prueba');

    // PASARELA DE PAGO (3 pasos)

    // 1. Envío (solo mostrar formulario)
    Route::get('/pasarela/envio', [PasarelaController::class, 'envio'])->name('cliente.pasarela.envio');
    // 2. Pago (mostrar pantalla de pago)
    Route::get('/pasarela/pago', [PasarelaController::class, 'pagoVista'])->name('cliente.pasarela.pago');
    // 2. Pago (procesar el pago)
    Route::post('/pasarela/pago', [PasarelaController::class, 'procesarPago'])->name('cliente.pasarela.pago.procesar');
    // 3. Confirmación (solo vista final)
    Route::get('/pasarela/confirmacion', [PasarelaController::class, 'confirmacion'])->name('cliente.pasarela.confirmacion');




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
    Route::get('/pedidos', [AdminController::class, 'verPedidos'])->name('admin.pedidos');
        Route::get('/pedidos/{id}', [AdminController::class, 'detallesPedido'])->name('admin.pedidos.detalles');
        Route::post('/admin/pedidos/{id}/estado', [AdminController::class, 'actualizarEstado'])->name('admin.pedidos.estado');
    Route::get('/personalizados', [AdminController::class, 'personalizados'])->name('admin.personalizados');
    Route::get('/proveedores', [AdminController::class, 'proveedores'])->name('admin.proveedores');
        Route::get('/proveedores/crear', [AdminController::class, 'crearProveedor'])->name('admin.proveedores.create');
        Route::post('/proveedores', [AdminController::class, 'storeProveedor'])->name('admin.proveedores.store');
        Route::get('/proveedores/{id}/editar', [AdminController::class, 'editarProveedor'])->name('admin.proveedores.edit');
        Route::put('/proveedores/{id}', [AdminController::class, 'updateProveedor'])->name('admin.proveedores.update');
        Route::delete('/proveedores/{id}', [AdminController::class, 'eliminarProveedor'])->name('admin.proveedores.destroy');

    Route::get('/categorias', [AdminController::class, 'categorias'])->name('admin.categorias');
    Route::get('/categorias/crear', [AdminController::class, 'crearCategoria'])->name('admin.categorias.create');
    Route::post('/categorias', [AdminController::class, 'storeCategoria'])->name('admin.categorias.store');
    Route::get('/categorias/{id}/editar', [AdminController::class, 'editarCategoria'])->name('admin.categorias.edit');
    Route::put('/categorias/{id}', [AdminController::class, 'updateCategoria'])->name('admin.categorias.update');
    Route::delete('/categorias/{id}', [AdminController::class, 'eliminarCategoria'])->name('admin.categorias.destroy');


});
