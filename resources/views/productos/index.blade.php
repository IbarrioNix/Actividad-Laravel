@extends('layouts.base')
@section('content')
<main class="productos-main">
    @include('layouts.components.alert')

    {{-- Hero header con botón integrado --}}
    <div class="productos-hero">
        <div class="productos-hero__text">
            <h2 class="productos-hero__title">Nuestros Productos</h2>
            <p class="productos-hero__sub">Encuentra lo que necesitas</p>
        </div>
        <a href="{{ route('productos.create') }}" class="btn-agregar">
            <i class="bi bi-plus-lg"></i>
            Agregar Producto
        </a>
    </div>

    {{-- Grid de productos --}}
    <div class="productos-grid">
        @foreach($productos as $producto)
            @component('layouts.components.card')
                @slot('imag', $producto->imagen)
                @slot('title', $producto->titulo)
                @slot('content', $producto->descripcion)
                @slot('precio', '$' . number_format($producto->precio))
                @slot('valor', 'Comprar')
                @slot('acciones')
                    <a href="{{ route('productos.edit', $producto->id) }}"
                        class="btn-accion btn-editar">
                        <i class="bi bi-pencil-square"></i> Editar
                    </a>
                    <form action="{{ route('productos.destroy', $producto->id) }}"
                        method="POST"
                        class="flex-fill"
                        onsubmit="return confirm('¿Eliminar este producto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-accion btn-eliminar w-100">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </form>
                @endslot
            @endcomponent
        @endforeach

        @if($productos->isEmpty())
            <div class="productos-empty">
                <i class="bi bi-box-seam productos-empty__icon"></i>
                <h5 class="productos-empty__title">No hay productos aún</h5>
                <p class="productos-empty__sub">Comienza agregando tu primer producto</p>
                <a href="{{ route('productos.create') }}" class="btn-agregar mt-3">
                    <i class="bi bi-plus-lg"></i> Agregar Producto
                </a>
            </div>
        @endif
    </div>
</main>
@endsection