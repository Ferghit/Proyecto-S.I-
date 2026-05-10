<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\User;
use App\Models\Videojuego;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVideojuegos = Videojuego::activos()->count();
        $juegosEnOferta = Videojuego::activos()->where('destacado', true)->count();
        $ventasTotales = Pedido::count();
        $usuariosRegistrados = User::count();

        return view('dashboard', compact(
            'totalVideojuegos',
            'juegosEnOferta',
            'ventasTotales',
            'usuariosRegistrados'
        ));
    }
}
