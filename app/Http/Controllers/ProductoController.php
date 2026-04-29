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
    $producto->titulo      = $request->titulo;
    $producto->descripcion = $request->descripcion;
    $producto->precio      = $request->precio;
    $producto->imagen      = $request->imagen;
    $producto->save();

    return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');  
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

    return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');  
}

    public function destroy($id){
    $producto = Productos::findOrFail($id);
    $producto->delete();

    return redirect()->route('productos.index')->with('danger', 'Producto eliminado correctamente.'); 
}
}
