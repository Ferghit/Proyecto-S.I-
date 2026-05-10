<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Videojuego;

class VideojuegoController extends Controller
{
    public function index()
    {
        $juegos = Videojuego::activos()->latest()->paginate(12);
        return view('videojuegos.index', compact('juegos'));
    }

    public function show(Videojuego $videojuego)
    {
        abort_unless($videojuego->activo, 404);
        return view('videojuegos.show', compact('videojuego'));
    }
}
