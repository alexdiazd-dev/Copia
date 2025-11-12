<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Rutas principales del proyecto D'Nokali / SweetCode
|--------------------------------------------------------------------------
*/

// 🟢 Página principal (vista pública)
Route::get('/', function () {
    return view('index'); // catálogo o landing principal
})->name('index');

// 🟣 Login y Registro compartido
Route::view('/login', 'login')->name('login');
Route::view('/registro', 'registro')->name('registro');

// ===========================================================
// 🧁 RUTAS DE CLIENTE
// ===========================================================
Route::prefix('cliente')->group(function () {
    Route::get('/catalogo', [ClienteController::class, 'catalogo'])->name('cliente.catalogo');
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
    Route::get('/pedidos', [AdminController::class, 'pedidos'])->name('admin.pedidos');
    Route::get('/personalizados', [AdminController::class, 'personalizados'])->name('admin.personalizados');
    Route::get('/proveedores', [AdminController::class, 'proveedores'])->name('admin.proveedores');
    Route::get('/categorias', [AdminController::class, 'categorias'])->name('admin.categorias');
});
