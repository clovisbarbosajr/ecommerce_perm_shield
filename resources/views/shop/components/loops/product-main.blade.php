<div class="product-loop-item">
    <a href="{{ route('product.single', $mainProduct->product_slug) }}">
        @if (count($mainProduct->images) > 0)
            <img src="{{ asset('storage/'.$mainProduct->images[0]->file) }}" alt="{{ $mainProduct->images[0]->alt }}">
        @else
            <img src="{{ asset('shop/images/products/no-image.png') }}" alt="Produto sem imagem">
        @endif
    </a>
    <div class="product-bottom-area">
        <a href="{{ route('product.single', $mainProduct->product_slug) }}"><h3 class="product-name">{{ $mainProduct->product_title }}</h3></a>
        <span class="product-price">{{ formatMoney($mainProduct->price, true) }}</span>
        <a href="{{ route('product.single', $mainProduct->product_slug) }}" class="product-link">Ver Mais</a>
    </div>
</div>
