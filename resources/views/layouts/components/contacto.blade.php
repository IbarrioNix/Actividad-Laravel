<div class="col">
    <div class="card h-100 border-0 shadow-sm rounded-4">
        <div class="card-body d-flex flex-column align-items-center p-3 text-center">

            <!-- Avatar con inicial -->
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-2"
                style="width: 48px; height: 48px; font-size: 1.2rem; font-weight: bold;">
                {{ strtoupper(substr($nombre, 0, 1)) }}
            </div>

            <h5 class="card-title fw-bold text-primary mb-1" style="font-size: 0.95rem;">{{ $nombre }}</h5>
            <p class="text-muted small mb-1">
                <i class="bi bi-telephone-fill me-1"></i>{{ $telefono }}
            </p>
            <p class="text-secondary small flex-grow-1">{{ $descripcion }}</p>
            </a>

        </div>
    </div>
</div>