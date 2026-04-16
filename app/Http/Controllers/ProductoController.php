<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Productos;

class ProductoController extends Controller
{
    public function index(){
        $productos = Productos::all();
        return view('productos.index', compact('productos'));
    }

    public function create(){
        return view('productos.create');
    }

    public function store(Request $request){
        
        $producto = new Productos;
        $producto->titulo     = $request->titulo;
        $producto->descripcion = $request->descripcion;
        $producto->precio     = $request->precio;
        $producto->imagen     = $request->imagen;
        $producto->save();

        /*$producto = new Productos;
        $producto->titulo='SmartWatch';
        $producto->descripcion='Reloj inteligente';
        $producto->precio='789.00';
        $producto->imagen='reloj.jpg';
        $producto->save();*/

        return redirect()->route('productos.index');
    }

    public function edit($id){
        $producto = Productos::findOrFail($id);
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, $id){
        $producto = Productos::findOrFail($id);
        $producto->titulo      = $request->titulo;
        $producto->descripcion = $request->descripcion;
        $producto->precio      = $request->precio;
        $producto->imagen      = $request->imagen;
        $producto->save();

        return redirect()->route('productos.index');
    }

    public function destroy($id){
        $producto = Productos::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index');
    }
}
