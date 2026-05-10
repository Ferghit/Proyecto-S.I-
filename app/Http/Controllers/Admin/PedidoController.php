<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Pedido\UpdateEstadoRequest;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pedido::with(['user', 'items.videojuego']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('numero_orden', 'like', '%' . $buscar . '%')
                    ->orWhere('email', 'like', '%' . $buscar . '%')
                    ->orWhere('nombres', 'like', '%' . $buscar . '%')
                    ->orWhereHas('user', function ($u) use ($buscar) {
                        $u->where('name', 'like', '%' . $buscar . '%')
                            ->orWhere('email', 'like', '%' . $buscar . '%');
                    });
            });
        }

        $pedidos = $query->latest()->paginate(10);
        $totalRecaudado = Pedido::sum('total');

        return view('admin.pedidos.index', compact('pedidos', 'totalRecaudado'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['user', 'items.videojuego']);
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function update(UpdateEstadoRequest $request, Pedido $pedido)
    {
        $pedido->update($request->validated());

        return redirect()->back()->with('success', 'Estado del pedido actualizado.');
    }
}
