@extends('layouts.base')

@section('header')
@endsection

@section('content')
 
    <main class="grow py-5 px-4 d-flex justify-content-center">
        @include('layouts.components.alert')
        <div class="w-100" style="max-width: 500px;">
            
            <h2 class="fw-bold text-primary text-center mb-1">Productos - Crear</h2>
            <p class="text-secondary text-center mb-5">Pestaña para añadir productos</p>

            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="txtTitulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="txtTitulo" name="titulo" placeholder="Título del producto">
                </div>

                <div class="mb-3">
                    <label for="txtDesc" class="form-label">Descripción</label>
                    <input type="text" class="form-control" id="txtDesc" name="descripcion" placeholder="Descripción del producto">
                </div>
                
                <div class="mb-3">
                    <label for="txtPrecio" class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="txtPrecio" name="precio" placeholder="0.00">
                </div>

                <div class="mb-3">
                    <label for="txtImagen" class="form-label">Imagen</label>
                    <input type="text" class="form-control" id="txtImagen" name="imagen" placeholder="Imagen">                
                </div>

                <button type="submit" class="btn btn-primary w-100">Guardar</button>
            </form>

        </div>

    </main>   
@endsection

@section('footer')
@endsection