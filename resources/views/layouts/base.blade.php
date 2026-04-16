<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}"> 
    <title>Proyecto Laravel</title>
</head>
<body class="d-flex flex-column min-vh-100">

    @include('layouts.partials.menu')

    @yield('content')
    
    @yield('footer')
    <!-- FOOTER -->
    <footer class="footer-custom text-white text-center py-3 mt-auto">
        <div class="d-flex justify-content-center gap-4 mb-1">
            <a href="{{route('inicio')}}" class="text-white-50 text-decoration-none small">Inicio</a>
            <a href="{{ route('productos.index') }}" class="text-white-50 text-decoration-none small">Productos</a>
            <a href="{{ route('agenda.index') }}" class="text-white-50 text-decoration-none small">Agenda</a>
            <a href="{{ route('contacto') }}" class="text-white-50 text-decoration-none small">Contacto</a>
            <a href="{{ route('tarea.index') }}" class="text-white-50 text-decoration-none small">Tarea</a>
        </div>
        <p class="mb-0 small">&copy; 2025 <strong>Mario Alberto Ibarra</strong> — Proyecto Laravel</p>
    </footer>

</body>
</html>