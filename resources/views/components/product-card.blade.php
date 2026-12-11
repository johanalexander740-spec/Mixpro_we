<article class="product-card" data-reveal>
    @if ($product->image_path)
        <img
            class="product-card-image"
            src="{{ asset('storage/'.$product->image_path) }}"
            alt="{{ $product->name }}"
            loading="lazy"
        >
    @else
        <div class="visual-slot product-card-image-slot" role="img" aria-label="Espacio reservado para una fotografía real de {{ $product->name }}">
            <span>Fotografía del producto</span>
            <small>ESPACIO RESERVADO</small>
        </div>
    @endif
    <div class="product-card-top">
        <span class="product-dot" aria-hidden="true"></span>
        <span class="product-code">{{ $product->code }}</span>
    </div>
    <h3>{{ $product->name }}</h3>
    <p>{{ $product->short_description }}</p>
    <div class="product-uses"><span>APLICACIÓN</span><strong>{{ $product->uses }}</strong></div>
    <a class="product-card-link" href="{{ route('products.show', $product->slug) }}">Ver ficha de producto <span aria-hidden="true">↗</span></a>
</article>
