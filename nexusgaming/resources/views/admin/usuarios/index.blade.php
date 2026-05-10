@extends('layouts.app')

@section('title', 'Usuarios | Admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-semibold text-white">Usuarios</h2>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/95 p-6">
        <form action="{{ route('admin.usuarios.index') }}" method="GET" class="mb-6 flex gap-4">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre o email..." class="w-full max-w-xs rounded-2xl border border-slate-800 bg-slate-950 px-4 py-2 text-sm text-white focus:border-sky-500 outline-none">
            <button type="submit" class="rounded-2xl bg-slate-800 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Rol</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Registro</th>
                        <th class="px-6 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($usuarios as $user)
                    <tr class="hover:bg-slate-800/50 transition">
                        <td class="px-6 py-4 text-white font-medium">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-sky-500/10 text-sky-500' : 'bg-slate-500/10 text-slate-400' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500' }}">
                                {{ $user->is_active ? 'Activo' : 'Bloqueado' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.usuarios.edit', $user) }}" class="text-sky-400 hover:text-sky-300">Editar</a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $usuarios->links() }}
        </div>
    </div>
</div>
@endsection
