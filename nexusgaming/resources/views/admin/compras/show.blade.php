@extends('layouts.app')

@section('title', 'Detalle Compra | Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Detalle de Compra #{{ $compra->id }}</h2>
        <a href="{{ route('admin.compras.index') }}" class="text-sky-400 hover:text-sky-300">&larr; Volver al listado</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-4">
            <h3 class="text-lg font-semibold text-white border-b border-slate-800 pb-2">Información del Cliente</h3>
            <div>
                <p class="text-xs text-slate-500 uppercase">Nombre Completo</p>
                <p class="text-white">{{ $compra->nombres }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase">Email</p>
                <p class="text-white">{{ $compra->email }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase">Dirección</p>
                <p class="text-white">{{ $compra->direccion }}, {{ $compra->ciudad }}, {{ $compra->pais }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-4">
            <h3 class="text-lg font-semibold text-white border-b border-slate-800 pb-2">Información del Pago</h3>
            <div>
                <p class="text-xs text-slate-500 uppercase">Videojuego</p>
                <p class="text-white font-bold">{{ $compra->videojuego?->nombre }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase">Total Pagado</p>
                <p class="text-2xl font-bold text-sky-400">S/ {{ number_format($compra->total, 2) }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase">Tarjeta (Últimos 4)</p>
                <p class="text-white">**** **** **** {{ $compra->numero_tarjeta_mask }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8">
        <h3 class="text-lg font-semibold text-white mb-4">Actualizar Estado</h3>
        <form action="{{ route('admin.compras.update', $compra) }}" method="POST" class="flex gap-4">
            @csrf @method('PUT')
            <select name="estado" class="flex-1 rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                <option value="pendiente" {{ $compra->estado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="completado" {{ $compra->estado === 'completado' ? 'selected' : '' }}>Completado</option>
                <option value="cancelado" {{ $compra->estado === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
            <button type="submit" class="rounded-2xl bg-sky-500 px-8 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar</button>
        </form>
    </div>
</div>
@endsection
