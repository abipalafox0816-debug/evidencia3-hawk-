<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catalog;

class CatalogController extends Controller
{
    public function index()
    {
        $catalogs = Catalog::all();
        return view('catalog.index', compact('catalogs'));
    }

    public function create()
    {
        return view('catalog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'precio'   => 'required|numeric|min:0',
        ]);

        Catalog::create($request->all());
        return redirect()->route('catalog.index')->with('success', 'Producto agregado correctamente.');
    }

    public function show(string $id)
    {
        $catalog = Catalog::findOrFail($id);
        return view('catalog.show', compact('catalog'));
    }

    public function edit(string $id)
    {
        $catalog = Catalog::findOrFail($id);
        return view('catalog.edit', compact('catalog'));
    }

    public function update(Request $request, string $id)
    {
        $catalog = Catalog::findOrFail($id);
        $catalog->update($request->all());
        return redirect()->route('catalog.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(string $id)
    {
        Catalog::findOrFail($id)->delete();
        return redirect()->route('catalog.index')->with('success', 'Producto eliminado.');
    }
}