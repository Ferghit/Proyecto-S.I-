<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\Carrito\ActualizarRequest;
use App\Http\Requests\Shop\Carrito\AgregarRequest;
use App\Models\Videojuego;
use App\Services\CarritoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function __construct(private readonly CarritoService $carrito)
    {
    }

    public function index(): View
    {
        $items = $this->carrito->obtener();
        $total = $this->carrito->total();
        $cantidad = $this->carrito->contar();

        return view('carrito.index', compact('items', 'total', 'cantidad'));
    }

    public function agregar(AgregarRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $videojuegoId = (int) $data['videojuego_id'];
        $cantidad = (int) ($data['cantidad'] ?? 1);

        $this->carrito->agregar($videojuegoId, $cantidad);

        return redirect()->route('carrito.index')->with('success', 'Videojuego agregado al carrito.');
    }

    public function actualizar(ActualizarRequest $request, Videojuego $videojuego): RedirectResponse
    {
        $cantidad = (int) $request->validated()['cantidad'];
        $this->carrito->actualizar($videojuego->id, $cantidad);

        return redirect()->route('carrito.index')->with('success', 'Carrito actualizado.');
    }

    public function quitar(Videojuego $videojuego): RedirectResponse
    {
        $this->carrito->quitar($videojuego->id);

        return redirect()->route('carrito.index')->with('success', 'Item eliminado del carrito.');
    }

    public function vaciar(): RedirectResponse
    {
        $this->carrito->vaciar();

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado.');
    }
}
