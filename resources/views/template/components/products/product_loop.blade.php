<!-- Item -->

<div class="item">
    <!-- Item img -->
    <div class="item-img">
        @if (count($product->images) > 0)
            <img class="img-1" src="{{ asset('storage/' . $product->images[0]->file) }}" alt="">
            @if (isset($product->images[1]))
                <img class="img-2" src="{{ asset('storage/' . $product->images[1]->file) }}" alt="">
            @endif
        @else
            <img class="img-1" src="{{ asset('template/images/sem-imagem.png') }}" alt="">
            <img class="img-2" src="{{ asset('template/images/sem-imagem.png') }}" alt="">
        @endif
        <!-- Overlay -->
        <div class="overlay">
            <div class="position-center-center">
                <div class="inn">
                    @if (count($product->images) > 0)
                        <a href="{{ asset('storage/' . $product->images[0]->file) }}" data-lighter>
                            <i class="icon-magnifier"></i>
                        </a>
                    @endif

                    @if ($product->allow_order)
                        <a href="#" onclick="addProduct({{ $product->id }})">
                            <i class="icon-basket"></i>
                        </a>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <!-- Item Name -->
    <div class="item-name"> <a title="{{ $product->product_title }}"
            href="{{ route('product.single', $product->product_slug) }}">{{ mb_strimwidth($product->product_title, 0, 17) }}{{ Str::of($product->product_title)->length() > 17 ? '...' : '' }}
        </a>
        <p>{{ $product->category->category_title }}</p>
    </div>
    <!-- Price -->
    {{-- <span class="price"><small>$</small>299</span> --}}
</div>
