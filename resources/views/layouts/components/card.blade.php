{{-- card.blade.php --}}
<div class="col">
    <div class="product-card">
        <div class="product-card__img-wrap">
            <img src="assets/images/{{ $imag }}"
                 alt="Imagen del producto"
                 class="product-card__img">
        </div>
        <div class="product-card__body">
            <h6 class="product-card__title">{{ $title }}</h6>
            <p class="product-card__desc">{{ $content }}</p>

            <div class="product-card__footer">
                <span class="product-card__price">{{ $precio }}</span>
                <a href="#" class="btn-comprar">
                    <i class="bi bi-cart-plus"></i> {{ $valor }}
                </a>
            </div>

            @isset($acciones)
                <div class="product-card__acciones">
                    {{ $acciones }}
                </div>
            @endisset
        </div>
    </div>
</div>