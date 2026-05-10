@extends('layouts.app')

@section('title', 'Plataformas | Admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Plataformas</h2>
        <a href="{{ route('admin.plataformas.create') }}" class="rounded-3xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
            Nueva Plataforma
        </a>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6">
        <form action="{{ route('admin.plataformas.index') }}" method="GET" class="mb-6 flex gap-4">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre, slug o abreviatura..." class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
            <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">Filtrar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Abreviatura</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($plataformas as $plataforma)
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-6 py-4 text-white font-medium">{{ $plataforma->nombre }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $plataforma->slug }}</td>
                        <td class="px-6 py-4">{{ $plataforma->abreviatura }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $plataforma->activo ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500' }}">
                                {{ $plataforma->activo ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.plataformas.edit', $plataforma) }}" class="text-sky-400 hover:text-sky-300">Editar</a>
                                <form action="{{ route('admin.plataformas.destroy', $plataforma) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $plataformas->links() }}
        </div>
    </div>
</div>
@endsection
