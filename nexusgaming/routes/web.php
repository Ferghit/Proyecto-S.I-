<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\VideojuegoController;
use App\Models\Pedido;
use App\Models\User;
use App\Models\Videojuego;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CompraController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\ConfiguracionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/suscribir', [HomeController::class, 'suscribir'])->name('suscribir');

// Rutas de videojuegos (públicas)
Route::get('/videojuegos', [VideojuegoController::class, 'index'])->name('videojuegos.index');
Route::get('/videojuegos/{videojuego}', [VideojuegoController::class, 'show'])->name('videojuegos.show');

// Rutas protegidas (requieren login)
Route::middleware(['auth'])->group(function () {
    // Pagos
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/{videojuego}', [PagoController::class, 'show'])->name('pagos.show');
    Route::post('/pagos', [PagoController::class, 'procesar'])->name('pagos.procesar');
    Route::get('/pagos/exito', [PagoController::class, 'exito'])->name('pagos.exito');

    // Admin - CRUD videojuegos
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            $juegos = Videojuego::latest()->paginate(15);
            $totalVideojuegos = Videojuego::activos()->count();
            $juegosEnOferta = Videojuego::activos()->where('destacado', true)->count();
            $ventasTotales = Pedido::count();
            $usuariosRegistrados = User::count();

            return view('dashboard', compact(
                'juegos',
                'totalVideojuegos',
                'juegosEnOferta',
                'ventasTotales',
                'usuariosRegistrados'
            ));
        })->name('dashboard');

        Route::get('/videojuegos', [VideojuegoController::class, 'adminIndex'])->name('videojuegos.index');
        Route::get('/videojuegos/crear', [VideojuegoController::class, 'create'])->name('videojuegos.create');
        Route::post('/videojuegos', [VideojuegoController::class, 'store'])->name('videojuegos.store');
        Route::get('/videojuegos/{videojuego}/editar', [VideojuegoController::class, 'edit'])->name('videojuegos.edit');
        Route::put('/videojuegos/{videojuego}', [VideojuegoController::class, 'update'])->name('videojuegos.update');
        Route::delete('/videojuegos/{videojuego}', [VideojuegoController::class, 'destroy'])->name('videojuegos.destroy');

        // CRUD Categorías
        Route::resource('categorias', CategoriaController::class)->except(['show']);

        // Gestión Usuarios
        Route::resource('usuarios', UserController::class)->only(['index', 'edit', 'update', 'destroy']);

        // Gestión Compras
        Route::resource('compras', CompraController::class)->only(['index', 'show', 'update']);

        // Reportes
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

        // Configuración
        Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::post('/configuracion', [ConfiguracionController::class, 'store'])->name('configuracion.store');
    });
});

// Rutas de autenticación (Breeze)
require __DIR__.'/auth.php';
