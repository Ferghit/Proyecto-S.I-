<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use App\Models\Suscriptor;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $query = Videojuego::activos();
        if ($buscar) {
            $query->where('nombre', 'LIKE', "%{$buscar}%")
                  ->orWhere('descripcion', 'LIKE', "%{$buscar}%");
        }

        $juegos = $query->paginate(12);
        $destacados = Videojuego::activos()->destacados()->get();

        return view('home', compact('juegos', 'destacados', 'buscar'));
    }

    public function suscribir(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'El correo es obligatorio.',
            'email.email'    => 'Ingresa un correo válido.',
        ]);

        Suscriptor::firstOrCreate(['email' => $request->email]);

        return back()->with('suscripcion', '¡Gracias por suscribirte!');
    }
}
