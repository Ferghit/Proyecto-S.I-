@extends('layouts.app')

@section('title', 'Pedidos | Admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Pedidos</h2>
        <div class="rounded-2xl bg-sky-500/10 border border-sky-500/20 px-6 py-3">
            <p class="text-xs text-sky-400 uppercase tracking-wider font-semibold">Total Recaudado</p>
            <p class="text-2xl font-bold text-white">S/ {{ number_format($totalRecaudado, 2) }}</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6">
        <form action="{{ route('admin.pedidos.index') }}" method="GET" class="mb-6 flex gap-4">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por orden, cliente o email..." class="w-full max-w-xs rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
            <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Orden</th>
                        <th class="px-6 py-4">Cliente</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($pedidos as $pedido)
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-6 py-4">
                            <p class="text-white font-medium">{{ $pedido->numero_orden ?? ('#' . $pedido->id) }}</p>
                            <p class="text-xs text-slate-500">{{ $pedido->metodo_pago ?? '—' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-white font-medium">{{ $pedido->user?->name ?? $pedido->nombres }}</p>
                            <p class="text-xs text-slate-500">{{ $pedido->email }}</p>
                        </td>
                        <td class="px-6 py-4 text-white font-bold">S/ {{ number_format($pedido->total, 2) }}</td>
                        <td class="px-6 py-4 text-slate-500 text-xs">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                @if($pedido->estado === 'completado') bg-emerald-500/10 text-emerald-500 
                                @elseif($pedido->estado === 'pendiente') bg-amber-500/10 text-amber-500
                                @else bg-rose-500/10 text-rose-500 @endif">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.pedidos.show', $pedido) }}" class="text-sky-400 hover:text-sky-300 font-medium">Ver detalle</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $pedidos->links() }}
        </div>
    </div>
</div>
@endsection
