<div class="col">
    <div class="card h-100 border-0 shadow-sm rounded-4">
        <img src="assets/images/{{ $imag }}" alt="Imagen Perdida" class="card-img-top card-img-custom rounded-top-4">
        <div class="card-body d-flex flex-column p-4">
            <h5 class="card-title fw-bold text-primary">{{ $title }}</h5>
            <p class="card-text text-secondary small grow">{{ $content }}</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-bold text-success fs-5">{{ $precio }}</span>
                <a href="#" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">{{ $valor }}</a>
            </div>

            {{-- Slot opcional para acciones de editar/eliminar --}}
            @isset($acciones)
                <div class="d-flex gap-2 mt-3 pt-3 border-top">
                    {{ $acciones }}
                </div>
            @endisset

        </div>
    </div>
</div>