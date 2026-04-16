@extends('layouts.base')

@section('header')
@endsection

@section('content')

    <main class="flex-grow-1 py-5 px-4">
        <h2 class="fw-bold text-primary text-center mb-1">Agenda de Contactos</h2>
        <p class="text-secondary text-center mb-5">Todos tus contactos en un solo lugar</p>

        <!-- GRID DE CONTACTOS -->
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">

            <!-- Contacto 1 -->
            @component('layouts.components.contacto')
                @slot('nombre', 'Ana García')
                @slot('telefono', '+52 555 123 4567')
                @slot('descripcion', 'Amiga cercana')
            @endcomponent

            <!-- Contacto 2 -->
            @component('layouts.components.contacto')
                @slot('nombre', 'Carlos López')
                @slot('telefono', '+52 555 987 6543')
                @slot('descripcion', 'Compañero de trabajo')
            @endcomponent

            <!-- Contacto 3 -->
            @component('layouts.components.contacto')
                @slot('nombre', 'María Torres')
                @slot('telefono', '+52 555 456 7890')
                @slot('descripcion', 'Familiar')
            @endcomponent

            <!-- Contacto 4 -->
            @component('layouts.components.contacto')
                @slot('nombre', 'Luis Martínez')
                @slot('telefono', '+52 555 321 0987')
                @slot('descripcion', 'Cliente frecuente')
            @endcomponent

            <!-- Contacto 5 -->
            @component('layouts.components.contacto')
                @slot('nombre', 'Sofía Ramírez')
                @slot('telefono', '+52 555 654 3210')
                @slot('descripcion', 'Proveedora')
            @endcomponent

        </div>
    </main>

@endsection

@section('footer')
@endsection