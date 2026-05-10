@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Carrito</h2>
        <span class="text-sm text-slate-400">{{ $cantidad }} item(s)</span>
    </div>

    @if(empty($items))
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-10 text-center">
            <p class="text-slate-300">Tu carrito está vacío.</p>
            <a href="{{ route('videojuegos.index') }}" class="mt-4 inline-flex rounded-2xl bg-sky-500 px-6 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">
                Ver videojuegos
            </a>
        </div>
    @else
        <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6 space-y-4">
            @foreach($items as $item)
                @php($juego = $item['videojuego'])
                <div class="flex flex-col gap-4 rounded-3xl border border-slate-800 bg-slate-950/40 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <img src="{{ $juego->imagen_url }}" alt="{{ $juego->nombre }}" class="h-14 w-14 rounded-2xl object-cover">
                        <div>
                            <p class="text-white font-semibold">{{ $juego->nombre }}</p>
                            <p class="text-sm text-slate-400">S/ {{ number_format($juego->precio, 2) }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form action="{{ route('carrito.actualizar', $juego) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="number" name="cantidad" min="1" value="{{ $item['cantidad'] }}" class="w-24 rounded-2xl border border-slate-800 bg-slate-950 px-3 py-2 text-sm text-white focus:border-sky-500 outline-none">
                            <button type="submit" class="rounded-2xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">Actualizar</button>
                        </form>

                        <div class="text-right sm:min-w-[140px]">
                            <p class="text-xs text-slate-500 uppercase tracking-wider">Subtotal</p>
                            <p class="text-white font-bold">S/ {{ number_format($item['subtotal'], 2) }}</p>
                        </div>

                        <form action="{{ route('carrito.quitar', $juego) }}" method="POST" onsubmit="return confirm('¿Quitar este item?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-2xl bg-rose-500/20 px-4 py-2 text-sm font-semibold text-rose-200 hover:bg-rose-500/30 transition">Quitar</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col gap-4 rounded-3xl border border-slate-800 bg-slate-900/95 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">Total</p>
                <p class="text-3xl font-bold text-white">S/ {{ number_format($total, 2) }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <form action="{{ route('carrito.vaciar') }}" method="POST" onsubmit="return confirm('¿Vaciar carrito?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition">Vaciar</button>
                </form>
                <a href="{{ route('checkout.create') }}" class="rounded-2xl bg-sky-500 px-6 py-3 text-sm font-semibold text-slate-950 hover:bg-sky-400 transition text-center">
                    Ir a checkout
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
