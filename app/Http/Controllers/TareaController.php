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

    public function create(){
        return view('tareas.create');


        /*$tarea = new Tarea;
        $tarea->titulo='Vacaciones';
        $tarea->descripcion='Del 30 de Marzo al 10 de Abril';
        $tarea->fecha='2026-03-20';
        $tarea->atendido=0;
        $tarea->save();*/

        return redirect()->route('tarea.index');
    }

    public function store(Request $request){
        $tarea = new Tarea;
        $tarea->titulo      = $request->titulo;
        $tarea->descripcion = $request->descripcion;
        $tarea->fecha       = $request->fecha;
        $tarea->atendido    = $request->has('atendido') ? 1 : 0;
        $tarea->save();

        return redirect()->route('tarea.index');
    }

    public function edit($id){

        $tarea = Tarea::findOrFail($id);
        return view('tareas.edit', compact('tarea'));
    }

    public function update(Request $request, $id){
        $tarea = Tarea::findOrFail($id);
        $tarea->titulo      = $request->titulo;
        $tarea->descripcion = $request->descripcion;
        $tarea->fecha       = $request->fecha;
        $tarea->atendido    = $request->has('atendido') ? 1 : 0;
        $tarea->save();

        return redirect()->route('tarea.index');
    }

    public function destroy($id){
        $tarea = Tarea::findOrFail($id);
        $tarea->delete();

        return redirect()->route('tarea.index');
    }
}