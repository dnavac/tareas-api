<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        return Categorias::all();
    }

    public function show(Request $request, $id)
    {
        return Categorias::findOrFail($id);
    }

    public function store(Request $request)
    {
        $categoria = Categorias::create($request->all());
        return response()->json($categoria, 201);
    }

    public function update(Request $request, $id)
    {
        $categoria = Categorias::findOrFail($id);
        $categoria->update($request->all());
        return response()->json($categoria, 200);
    }

    public function destroy(Request $request, $id)
    {
        $categoria = Categorias::findOrFail($id);
        $categoria->delete();
        return response()->json(null, 204);
    }
}
