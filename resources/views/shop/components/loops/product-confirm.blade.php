<div class="product-item">
    <div class="img-product">
        @if (count($cItem->productData->images) > 0)
            <img src="{{ Storage::url($cItem->productData->images[0]->file) }}" width="70px" alt="{{ $cItem->productData->images[0]->alt }}">
        @else
            <img src="{{ asset('shop/images/products/no-image.png') }}" width="70px" alt="">
        @endif
        <span class="prod-qt">{{ ($cItem->qty)?$cItem->qty:$cItem->product_qt }}</span>
    </div>
    <div class="side-area">
        <div class="product-item-name">{{ $cItem->productData->product_title }}</div>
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
