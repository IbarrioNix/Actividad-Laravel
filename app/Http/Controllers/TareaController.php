<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::all();
        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        return view('tareas.create');
    }

    public function store(Request $request)
    {
        $tarea = new Tarea;
        $tarea->titulo      = $request->titulo;
        $tarea->descripcion = $request->descripcion;
        $tarea->fecha       = $request->fecha;
        $tarea->atendido    = $request->has('atendido') ? 1 : 0;
        $tarea->save();

        return redirect()->route('tarea.index')->with('success', 'Tarea creada correctamente.');
    }

    public function edit($id)
    {
        $tarea = Tarea::findOrFail($id);
        return view('tareas.edit', compact('tarea'));
    }

    public function update(Request $request, $id)
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->titulo      = $request->titulo;
        $tarea->descripcion = $request->descripcion;
        $tarea->fecha       = $request->fecha;
        $tarea->atendido    = $request->has('atendido') ? 1 : 0;
        $tarea->save();

        return redirect()->route('tarea.index')->with('success', 'Tarea actualizada correctamente.');
    }

    public function destroy($id)
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->delete();

        return redirect()->route('tarea.index')->with('danger', 'Tarea eliminada correctamente.');
    }
}