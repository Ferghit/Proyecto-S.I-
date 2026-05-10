@extends('layouts.app')

@section('title', 'Videojuegos')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-semibold text-white">Videojuegos</h2>
        </div>

        <div class="grid gap-x-14 gap-y-12 px-2 sm:grid-cols-2 sm:px-4 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($juegos as $juego)
                <a href="{{ route('videojuegos.show', $juego) }}" class="group mx-auto flex h-[320px] w-full max-w-xs flex-col overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/95 transition hover:border-slate-700">
                    <div class="h-40 w-full flex-none overflow-hidden bg-slate-950">
                        <img src="{{ $juego->imagen_url }}" alt="{{ $juego->nombre }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]" />
                    </div>
                    <div class="flex min-h-0 flex-1 flex-col p-4">
                        <p class="truncate text-base font-semibold text-white">{{ $juego->nombre }}</p>
                        <p class="mt-2 max-h-10 overflow-hidden text-xs leading-relaxed text-slate-400">{{ $juego->descripcion }}</p>
                        <div class="mt-auto pt-3">
                            <p class="text-sky-400 font-bold">S/ {{ number_format($juego->precio, 2) }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div>
            {{ $juegos->links() }}
        </div>
    </div>
@endsection
