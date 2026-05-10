<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ConfiguracionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlataformaController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideojuegoController as AdminVideojuegoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Shop\CarritoController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\VideojuegoController as ShopVideojuegoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group([], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/suscribir', [HomeController::class, 'suscribir'])->name('suscribir');

    Route::get('/videojuegos', [ShopVideojuegoController::class, 'index'])->name('videojuegos.index');
    Route::get('/videojuegos/{videojuego}', [ShopVideojuegoController::class, 'show'])->name('videojuegos.show');
});

Route::group([], function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/items', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::patch('/carrito/items/{videojuego}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/items/{videojuego}', [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::delete('/carrito', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/exito/{pedido}', [CheckoutController::class, 'success'])->name('checkout.success');
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('videojuegos', AdminVideojuegoController::class)->except(['show']);
    Route::resource('plataformas', PlataformaController::class)->except(['show']);
    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::resource('usuarios', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::resource('pedidos', PedidoController::class)->only(['index', 'show', 'update']);

    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::post('/configuracion', [ConfiguracionController::class, 'store'])->name('configuracion.store');
});

// Rutas de autenticación (Breeze)
require __DIR__.'/auth.php';
