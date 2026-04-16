    <!-- HEADER -->
    <nav class="navbar navbar-dark px-4 py-3 header-gradient shadow-sm">
        <span class="navbar-brand fw-bold fs-5">Laravel <span class="text-info">App</span></span>
        <div class="d-flex gap-3 align-items-center">
            <a href="{{ url('/') }}" class="text-white-50 text-decoration-none small">Inicio</a>
            <a href="{{ url('/productos') }}" class="text-white-50 text-decoration-none">Productos</a>
            <a href="{{ url('/agenda') }}" class="text-white-50 text-decoration-none">Agenda</a>
            <a href="{{ url('/tarea') }}" class="text-white-50 text-decoration-none">Tarea</a>
            <a href="{{ url('/contacto') }}" class="btn btn-light btn-sm rounded-pill fw-semibold text-primary">Contáctanos →</a>
        </div>
    </nav>