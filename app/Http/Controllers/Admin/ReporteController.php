<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Videojuego;
use App\Models\User;
use App\Models\Pedido;
use App\Models\Categoria;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        $totalVideojuegos = Videojuego::count();
        $totalUsuarios = User::count();
        $totalCompras = Pedido::count();
        $ingresosTotales = Pedido::sum('total');

        $topJuegos = Videojuego::withCount('pedidoItems')
            ->orderBy('pedido_items_count', 'desc')
            ->take(5)
            ->get();

        $ventasPorCategoria = Categoria::withCount('videojuegos')
            ->get();

        $ventasPorMes = Pedido::select(
                DB::raw('count(id) as total'),
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes")
            )
            ->groupBy('mes')
            ->orderBy('mes', 'desc')
            ->take(6)
            ->get();

        return view('admin.reportes.index', compact(
            'totalVideojuegos',
            'totalUsuarios',
            'totalCompras',
            'ingresosTotales',
            'topJuegos',
            'ventasPorCategoria',
            'ventasPorMes'
        ));
    }
}
