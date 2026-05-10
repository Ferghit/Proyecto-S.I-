@extends('layouts.app')

@section('title', 'Detalle Pedido | Admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Detalle de Pedido {{ $pedido->numero_orden ?? ('#' . $pedido->id) }}</h2>
        <a href="{{ route('admin.pedidos.index') }}" class="text-sky-400 hover:text-sky-300">&larr; Volver al listado</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-4">
            <h3 class="text-lg font-semibold text-white border-b border-slate-800 pb-2">Información del Cliente</h3>
            <div>
                <p class="text-xs text-slate-500 uppercase">Nombre</p>
                <p class="text-white">{{ $pedido->nombres }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase">Email</p>
                <p class="text-white">{{ $pedido->email }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase">Dirección</p>
                <p class="text-white">{{ $pedido->direccion }}, {{ $pedido->ciudad }}, {{ $pedido->pais }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-4">
            <h3 class="text-lg font-semibold text-white border-b border-slate-800 pb-2">Totales</h3>
            <div class="flex items-center justify-between">
                <p class="text-xs text-slate-500 uppercase">Subtotal</p>
                <p class="text-white font-semibold">S/ {{ number_format($pedido->subtotal ?? $pedido->total, 2) }}</p>
            </div>
            <div class="flex items-center justify-between">
                <p class="text-xs text-slate-500 uppercase">IGV</p>
                <p class="text-white font-semibold">S/ {{ number_format($pedido->igv ?? 0, 2) }}</p>
            </div>
            <div class="flex items-center justify-between border-t border-slate-800 pt-4">
                <p class="text-xs text-slate-500 uppercase">Total</p>
                <p class="text-2xl font-bold text-sky-400">S/ {{ number_format($pedido->total, 2) }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-5">
        <h3 class="text-lg font-semibold text-white">Items</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Videojuego</th>
                        <th class="px-6 py-4">Cantidad</th>
                        <th class="px-6 py-4">Precio</th>
                        <th class="px-6 py-4">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($pedido->items as $item)
                    <tr>
                        <td class="px-6 py-4 text-white font-medium">{{ $item->videojuego?->nombre ?? '—' }}</td>
                        <td class="px-6 py-4">{{ $item->cantidad }}</td>
                        <td class="px-6 py-4">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                        <td class="px-6 py-4 text-white font-semibold">S/ {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8">
        <h3 class="text-lg font-semibold text-white mb-4">Actualizar Estado</h3>
        <form action="{{ route('admin.pedidos.update', $pedido) }}" method="POST" class="flex gap-4">
            @csrf @method('PUT')
            <select name="estado" class="flex-1 rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                <option value="pendiente" {{ $pedido->estado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="completado" {{ $pedido->estado === 'completado' ? 'selected' : '' }}>Completado</option>
                <option value="cancelado" {{ $pedido->estado === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
            <button type="submit" class="rounded-2xl bg-sky-500 px-8 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar</button>
        </form>
    </div>
</div>
@endsection
