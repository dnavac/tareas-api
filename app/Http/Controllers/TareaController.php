<?php

namespace App\Http\Controllers;

use App\Models\Tareas;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index(Request $request)
    {
        return Tareas::all();
    }

    public function show(Request $request, $id)
    {
        return Tareas::findOrFail($id);
    }

    public function store(Request $request)
    {
        $tarea = Tareas::create($request->all());
        return response()->json($tarea, 201);
    }

    public function update(Request $request, $id)
    {
        $tarea = Tareas::findOrFail($id);
        $tarea->update($request->all());
        return response()->json($tarea, 200);
    }

    public function destroy(Request $request, $id)
    {
        $tarea = Tareas::findOrFail($id);
        $tarea->delete();
        return response()->json(null, 204);
    }
}
