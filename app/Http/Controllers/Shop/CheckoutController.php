<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\Checkout\StoreRequest;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Videojuego;
use App\Services\CarritoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CarritoService $carrito)
    {
    }

    public function create(): View
    {
        $items = $this->carrito->obtener();
        $total = $this->carrito->total();

        return view('pagos', compact('items', 'total'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $items = $this->carrito->obtener();

        if (empty($items)) {
            return redirect()->route('carrito.index')->with('success', 'Tu carrito está vacío.');
        }

        $data = $request->validated();

        $pedido = DB::transaction(function () use ($items, $data) {
            $ids = array_map(fn ($item) => $item['videojuego']->id, $items);

            $videojuegos = Videojuego::whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;

            foreach ($items as $item) {
                $juego = $videojuegos->get($item['videojuego']->id);
                $cantidad = (int) $item['cantidad'];

                if (!$juego || $juego->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Stock insuficiente para uno o más items del carrito.',
                    ]);
                }

                $subtotal += (float) $juego->precio * $cantidad;
            }

            $igv = 0.0;
            $total = $subtotal + $igv;

            $mask = '**** **** **** ' . substr($data['numero_tarjeta'], -4);

            $pedido = Pedido::create([
                'user_id' => auth()->id(),
                'numero_orden' => null,
                'subtotal' => $subtotal,
                'igv' => $igv,
                'metodo_pago' => $data['metodo_pago'] ?? 'tarjeta',
                'total' => $total,
                'nombres' => $data['nombres'],
                'email' => $data['email'],
                'direccion' => $data['direccion'],
                'ciudad' => $data['ciudad'],
                'pais' => $data['pais'],
                'codigo_postal' => $data['codigo_postal'],
                'titular_tarjeta' => $data['titular_tarjeta'],
                'numero_tarjeta_mask' => $mask,
                'estado' => 'completado',
            ]);

            $pedido->update(['numero_orden' => $pedido->generarNumeroOrden()]);

            foreach ($items as $item) {
                $juego = $videojuegos->get($item['videojuego']->id);
                $cantidad = (int) $item['cantidad'];
                $precioUnitario = (float) $juego->precio;

                PedidoItem::create([
                    'pedido_id' => $pedido->id,
                    'videojuego_id' => $juego->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $precioUnitario * $cantidad,
                ]);

                $juego->update(['stock' => $juego->stock - $cantidad]);
            }

            return $pedido;
        });

        $this->carrito->vaciar();

        return redirect()->route('checkout.success', $pedido);
    }

    public function success(Pedido $pedido)
    {
        $pedido->load(['items.videojuego']);

        return view('pagos_exito', compact('pedido'));
    }
}
