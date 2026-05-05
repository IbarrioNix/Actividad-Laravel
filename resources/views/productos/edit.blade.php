@extends('layouts.base')

@section('header')
@endsection

@section('content')
<main class="edit-main">
    @include('layouts.components.alert')

    <div class="edit-card">

        {{-- Ícono decorativo superior --}}
        <div class="edit-card__icon">
            <i class="bi bi-pencil-square"></i>
        </div>

        <h2 class="edit-card__title">Editar Producto</h2>
        <p class="edit-card__sub">Modifica los datos del producto</p>

        <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="edit-field">
                <label for="txtTitulo" class="edit-label">Título</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-tag edit-input-icon"></i>
                    <input type="text" class="edit-input" id="txtTitulo" name="titulo"
                           value="{{ $producto->titulo }}" placeholder="Título del producto">
                </div>
            </div>

            <div class="edit-field">
                <label for="txtDesc" class="edit-label">Descripción</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-card-text edit-input-icon"></i>
                    <input type="text" class="edit-input" id="txtDesc" name="descripcion"
                           value="{{ $producto->descripcion }}" placeholder="Descripción del producto">
                </div>
            </div>

            <div class="edit-field">
                <label for="txtPrecio" class="edit-label">Precio</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-currency-dollar edit-input-icon"></i>
                    <input type="number" step="0.01" min="0" class="edit-input" id="txtPrecio"
                           name="precio" value="{{ $producto->precio }}" placeholder="0.00">
                </div>
            </div>

            <div class="edit-field">
                <label for="txtImagen" class="edit-label">Imagen</label>
                <div class="edit-input-wrap">
                    <i class="bi bi-image edit-input-icon"></i>
                    <input type="text" class="edit-input" id="txtImagen" name="imagen"
                           value="{{ $producto->imagen }}" placeholder="nombre-imagen.jpg">
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ route('productos.index') }}" class="btn-edit-cancel">
                    <i class="bi bi-arrow-left"></i> Cancelar
                </a>
                <button type="submit" class="btn-edit-save">
                    <i class="bi bi-check-lg"></i> Guardar cambios
                </button>
            </div>

        </form>
    </div>
</main>
@endsection

@section('footer')
@endsection