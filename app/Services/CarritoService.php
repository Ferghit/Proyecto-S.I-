<?php

namespace App\Services;

use App\Models\Videojuego;

class CarritoService
{
    private const SESSION_KEY = 'carrito';

    public function agregar(int $videojuegoId, int $cantidad = 1): void
    {
        $cantidad = max(1, $cantidad);

        $carrito = session()->get(self::SESSION_KEY, []);
        $carrito[$videojuegoId] = ($carrito[$videojuegoId] ?? 0) + $cantidad;

        session()->put(self::SESSION_KEY, $carrito);
    }

    public function quitar(int $videojuegoId): void
    {
        $carrito = session()->get(self::SESSION_KEY, []);
        unset($carrito[$videojuegoId]);
        session()->put(self::SESSION_KEY, $carrito);
    }

    public function actualizar(int $videojuegoId, int $cantidad): void
    {
        $carrito = session()->get(self::SESSION_KEY, []);

        if ($cantidad <= 0) {
            unset($carrito[$videojuegoId]);
        } else {
            $carrito[$videojuegoId] = $cantidad;
        }

        session()->put(self::SESSION_KEY, $carrito);
    }

    public function obtener(): array
    {
        $carrito = session()->get(self::SESSION_KEY, []);

        if (empty($carrito)) {
            return [];
        }

        $videojuegos = Videojuego::whereIn('id', array_keys($carrito))
            ->get()
            ->keyBy('id');

        $items = [];

        foreach ($carrito as $videojuegoId => $cantidad) {
            $videojuego = $videojuegos->get($videojuegoId);
            if (!$videojuego) {
                continue;
            }

            $items[] = [
                'videojuego' => $videojuego,
                'cantidad' => (int) $cantidad,
                'subtotal' => (float) $videojuego->precio * (int) $cantidad,
            ];
        }

        return $items;
    }

    public function total(): float
    {
        return array_reduce($this->obtener(), function (float $carry, array $item): float {
            return $carry + (float) $item['subtotal'];
        }, 0.0);
    }

    public function contar(): int
    {
        $carrito = session()->get(self::SESSION_KEY, []);
        return array_sum(array_map('intval', $carrito));
    }

    public function vaciar(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
