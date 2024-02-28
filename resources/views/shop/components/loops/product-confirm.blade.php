<div class="product-item">
    <div class="img-product">
        @if (count($cItem->productData->images) > 0)
            <img src="{{ Storage::url($cItem->productData->images[0]->file) }}" width="70px" alt="{{ $cItem->productData->images[0]->alt }}">
        @else
            <img src="{{ asset('shop/images/products/no-image.png') }}" width="70px" alt="">
        @endif
        <span class="prod-qt">1</span>
    </div>
    <div class="side-area">
        <h5 class="">{{ $cItem->productData->product_title }}</h5>
        <div class="variations">
            @if ($cItem->product_variations)
                @if (count(json_decode($cItem->product_variations)) > 0)
                    @foreach (json_decode($cItem->product_variations) as $variation)
                        {!! $variation !!}
                    @endforeach
                @endif
            @endif
        </div>
    </div>
</div>
