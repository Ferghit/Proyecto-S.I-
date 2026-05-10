<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Plataforma\StorePlataformaRequest;
use App\Http\Requests\Admin\Plataforma\UpdatePlataformaRequest;
use App\Models\Plataforma;
use Illuminate\Http\Request;

class PlataformaController extends Controller
{
    public function index(Request $request)
    {
        $query = Plataforma::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%')
                ->orWhere('abreviatura', 'like', '%' . $request->buscar . '%')
                ->orWhere('slug', 'like', '%' . $request->buscar . '%');
        }

        $plataformas = $query->orderBy('nombre')->paginate(10);

        return view('admin.plataformas.index', compact('plataformas'));
    }

    public function create()
    {
        return view('admin.plataformas.create');
    }

    public function store(StorePlataformaRequest $request)
    {
        Plataforma::create($request->validated());

        return redirect()->route('admin.plataformas.index')->with('success', 'Plataforma creada con éxito.');
    }

    public function edit(Plataforma $plataforma)
    {
        return view('admin.plataformas.edit', compact('plataforma'));
    }

    public function update(UpdatePlataformaRequest $request, Plataforma $plataforma)
    {
        $plataforma->update($request->validated());

        return redirect()->route('admin.plataformas.index')->with('success', 'Plataforma actualizada con éxito.');
    }

    public function destroy(Plataforma $plataforma)
    {
        $plataforma->delete();

        return redirect()->route('admin.plataformas.index')->with('success', 'Plataforma eliminada con éxito.');
    }
}
