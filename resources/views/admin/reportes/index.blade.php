@extends('layouts.app')

@section('title', 'Reportes | Admin')

@section('content')
<div class="space-y-6">
    <h2 class="text-3xl font-semibold text-white">Reportes y Estadísticas</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">Videojuegos</p>
            <p class="text-4xl font-bold text-white">{{ $totalVideojuegos }}</p>
        </div>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">Usuarios</p>
            <p class="text-4xl font-bold text-white">{{ $totalUsuarios }}</p>
        </div>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl">
            <p class="text-xs text-slate-500 uppercase tracking-widest font-semibold mb-2">Pedidos</p>
            <p class="text-4xl font-bold text-white">{{ $totalCompras }}</p>
        </div>
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 shadow-xl border-sky-500/20 bg-sky-500/5">
            <p class="text-xs text-sky-400 uppercase tracking-widest font-semibold mb-2">Ingresos</p>
            <p class="text-4xl font-bold text-white">S/ {{ number_format($ingresosTotales, 2) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 shadow-xl">
            <h3 class="text-xl font-semibold text-white mb-6">Top 5 Juegos Más Vendidos</h3>
            <div class="space-y-4">
                @foreach($topJuegos as $juego)
                <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <div class="flex items-center gap-4">
                        <img src="{{ $juego->imagen_url }}" class="h-10 w-10 rounded-lg object-cover">
                        <span class="text-white font-medium">{{ $juego->nombre }}</span>
                    </div>
                    <span class="text-sky-400 font-bold">{{ $juego->pedido_items_count }} ventas</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 shadow-xl">
            <h3 class="text-xl font-semibold text-white mb-6">Ventas por Categoría</h3>
            <div class="space-y-4">
                @foreach($ventasPorCategoria as $cat)
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">{{ $cat->nombre }}</span>
                        <span class="text-white font-bold">{{ $cat->videojuegos_count }} juegos</span>
                    </div>
                    <div class="h-2 w-full bg-slate-950 rounded-full overflow-hidden">
                        <div class="h-full bg-sky-500 rounded-full" style="width: {{ $totalVideojuegos > 0 ? ($cat->videojuegos_count / $totalVideojuegos) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
