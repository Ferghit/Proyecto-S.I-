@extends('layouts.app')

@section('title', 'Editar Usuario | Admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-semibold text-white">Editar Usuario: {{ $usuario->name }}</h2>
    </div>

    <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST" class="rounded-3xl border border-slate-800 bg-slate-900/95 p-8 space-y-6">
        @csrf @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Rol</label>
            <select name="role" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                <option value="customer" {{ old('role', $usuario->role) === 'customer' ? 'selected' : '' }}>Cliente</option>
                <option value="admin" {{ old('role', $usuario->role) === 'admin' ? 'selected' : '' }}>Administrador</option>
            </select>
            @error('role') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-400 mb-2">Estado</label>
            <select name="is_active" class="w-full rounded-2xl border border-slate-800 bg-slate-950 px-4 py-3 text-white focus:border-sky-500 outline-none">
                <option value="1" {{ old('is_active', $usuario->is_active) ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ old('is_active', $usuario->is_active) ? '' : 'selected' }}>Bloqueado</option>
            </select>
            @error('is_active') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 rounded-2xl bg-sky-500 py-3 font-semibold text-slate-950 hover:bg-sky-400 transition">Actualizar Usuario</button>
            <a href="{{ route('admin.usuarios.index') }}" class="flex-1 rounded-2xl bg-slate-800 py-3 text-center font-semibold text-white hover:bg-slate-700 transition">Cancelar</a>
        </div>
    </form>
</div>
@endsection
