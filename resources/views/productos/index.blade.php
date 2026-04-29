@extends('layouts.base')

@section('header')
@endsection

@section('content')

    <!-- MAIN -->
    <main class="grow py-5 px-4">
        @include('layouts.components.alert')
        <h2 class="fw-bold text-primary text-center mb-1">Nuestros Productos</h2>
        <p class="text-secondary text-center mb-5">Encuentra lo que necesitas</p>
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('productos.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Agregar Producto
            </a>
        </div>
        
        <!-- GRID DE PRODUCTOS -->
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">

            @foreach($productos as $producto)
    <div class="col">
        @component('layouts.components.card')
            @slot('imag', $producto->imagen)
            @slot('title', $producto->titulo)
            @slot('content', $producto->descripcion)
            @slot('precio', '$' . number_format($producto->precio))
            @slot('valor', 'Comprar')

            @slot('acciones')
                <a href="{{ route('productos.edit', $producto->id) }}"
                   class="btn btn-sm btn-outline-primary w-50">
                    <i class="bi bi-pencil"></i> Editar
                </a>
                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="w-50"
                      onsubmit="return confirm('¿Eliminar este producto?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </form>
            @endslot

        @endcomponent
    </div>
@endforeach

        </div>
    </main>

@endsection

@section('footer')
@endsection