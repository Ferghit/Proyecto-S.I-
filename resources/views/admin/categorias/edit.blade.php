@extends('layouts.app')

@section('title', 'Editar Categoría | Admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar Categoría: {{ $categoria->nombre }}</h2>
    </div>

    <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('nombre') border-rose-500 @enderror" required>
            @error('nombre') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $categoria->slug) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('slug') border-rose-500 @enderror" required>
            @error('slug') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Descripción</label>
            <textarea name="descripcion" rows="4" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">{{ old('descripcion', $categoria->descripcion) }}</textarea>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar</button>
            <a href="{{ route('admin.categorias.index') }}" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
@endsection
