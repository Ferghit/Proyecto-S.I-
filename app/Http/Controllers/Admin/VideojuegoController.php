<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Videojuego\StoreRequest;
use App\Http\Requests\Admin\Videojuego\UpdateRequest;
use App\Models\Categoria;
use App\Models\Plataforma;
use App\Models\Videojuego;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideojuegoController extends Controller
{
    public function index(Request $request)
    {
        $query = Videojuego::with('categoria', 'plataforma');

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('plataforma_id')) {
            $query->where('plataforma_id', $request->plataforma_id);
        }

        $videojuegos = $query->latest()->paginate(10);
        $categorias = Categoria::all();
        $plataformas = Plataforma::orderBy('nombre')->get();

        return view('admin.videojuegos.index', compact('videojuegos', 'categorias', 'plataformas'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $plataformas = Plataforma::orderBy('nombre')->get();
        return view('admin.videojuegos.create', compact('categorias', 'plataformas'));
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('videojuegos', 'public');
        }

        Videojuego::create($data);

        return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego creado con éxito.');
    }

    public function edit(Videojuego $videojuego)
    {
        $categorias = Categoria::all();
        $plataformas = Plataforma::orderBy('nombre')->get();
        return view('admin.videojuegos.edit', compact('videojuego', 'categorias', 'plataformas'));
    }

    public function update(UpdateRequest $request, Videojuego $videojuego)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($videojuego->imagen) {
                Storage::disk('public')->delete($videojuego->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('videojuegos', 'public');
        }

        $videojuego->update($data);

        return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego actualizado con éxito.');
    }

    public function destroy(Videojuego $videojuego)
    {
        if ($videojuego->imagen) {
            Storage::disk('public')->delete($videojuego->imagen);
        }

        $videojuego->delete();

        return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego eliminado con éxito.');
    }
}
