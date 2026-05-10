@extends('layouts.app')

@section('title', 'Editar Videojuego | Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar: {{ $videojuego->nombre }}</h2>
    </div>

    <form action="{{ route('admin.videojuegos.update', $videojuego) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $videojuego->nombre) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('nombre') border-rose-500 @enderror" required>
                @error('nombre') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Categoría</label>
                <select name="categoria_id" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>
                    <option value="">Seleccionar...</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ old('categoria_id', $videojuego->categoria_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Precio</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $videojuego->precio) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $videojuego->stock) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Plataforma</label>
                <select name="plataforma_id" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                    <option value="">Seleccionar...</option>
                    @foreach($plataformas as $plataforma)
                        <option value="{{ $plataforma->id }}" {{ old('plataforma_id', $videojuego->plataforma_id) == $plataforma->id ? 'selected' : '' }}>
                            {{ $plataforma->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('plataforma_id') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Imagen Actual</label>
                <div class="flex items-center gap-4">
                    <img src="{{ $videojuego->imagen_url }}" class="h-12 w-12 rounded-xl object-cover">
                    <input type="file" name="imagen" class="flex-1 text-slate-400 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-sky-500 file:text-slate-950 hover:file:bg-sky-400 transition">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Descripción</label>
            <textarea name="descripcion" rows="4" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none" required>{{ old('descripcion', $videojuego->descripcion) }}</textarea>
        </div>

        <div class="flex gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="destacado" value="1" {{ old('destacado', $videojuego->destacado) ? 'checked' : '' }} class="rounded border-slate-800 bg-slate-950 text-sky-500 focus:ring-sky-500">
                <span class="text-sm text-slate-400">Destacado</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="activo" value="1" {{ old('activo', $videojuego->activo) ? 'checked' : '' }} class="rounded border-slate-800 bg-slate-950 text-sky-500 focus:ring-sky-500">
                <span class="text-sm text-slate-400">Activo</span>
            </label>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar Videojuego</button>
            <a href="{{ route('admin.videojuegos.index') }}" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
@endsection
