@extends('layouts.app')

@section('title', 'Editar Plataforma | Admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar: {{ $plataforma->nombre }}</h2>
    </div>

    <form action="{{ route('admin.plataformas.update', $plataforma) }}" method="POST" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $plataforma->nombre) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('nombre') border-rose-500 @enderror" required>
                @error('nombre') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $plataforma->slug) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('slug') border-rose-500 @enderror" required>
                @error('slug') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Abreviatura</label>
                <input type="text" name="abreviatura" value="{{ old('abreviatura', $plataforma->abreviatura) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('abreviatura') border-rose-500 @enderror" required>
                @error('abreviatura') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Logo (ruta o URL)</label>
                <input type="text" name="logo" value="{{ old('logo', $plataforma->logo) }}" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none @error('logo') border-rose-500 @enderror">
                @error('logo') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <input type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $plataforma->activo) ? 'checked' : '' }} class="rounded border-slate-800 bg-slate-950 text-sky-500 focus:ring-sky-500">
            <label for="activo" class="text-sm text-slate-300">Activa</label>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Guardar cambios</button>
            <a href="{{ route('admin.plataformas.index') }}" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
@endsection
