@extends('layouts.base')

@section('header')
@endsection

@section('content')

    <main class="grow py-5 px-4 d-flex justify-content-center">
        @include('layouts.components.alert')
        <div class="w-100" style="max-width: 500px;">

            <h2 class="fw-bold text-primary text-center mb-1">Productos - Editar</h2>
            <p class="text-secondary text-center mb-5">Modifica los datos del producto</p>

            <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="txtTitulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="txtTitulo" name="titulo"
                           value="{{ $producto->titulo }}" placeholder="Título del producto">
                </div>

                <div class="mb-3">
                    <label for="txtDesc" class="form-label">Descripción</label>
                    <input type="text" class="form-control" id="txtDesc" name="descripcion"
                           value="{{ $producto->descripcion }}" placeholder="Descripción del producto">
                </div>

                <div class="mb-3">
                    <label for="txtPrecio" class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="txtPrecio"
                           name="precio" value="{{ $producto->precio }}" placeholder="0.00">
                </div>

                <div class="mb-3">
                    <label for="txtImagen" class="form-label">Imagen</label>
                    <input type="text" class="form-control" id="txtImagen" name="imagen"
                           value="{{ $producto->imagen }}" placeholder="Imagen">
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary w-50">Cancelar</a>
                    <button type="submit" class="btn btn-primary w-50">Guardar cambios</button>
                </div>

            </form>

        </div>

    </main>

@endsection

@section('footer')
@endsection