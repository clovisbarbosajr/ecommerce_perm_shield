<!-- Item -->
<div class="item">
    <!-- Item img -->
    <div class="item-img">
        @if (count($product->images) > 0)
            @php
                $imagePath = $product->images[0]->file;
                $imageAlt = $product->images[0]->alt ?? $product->product_title;
            @endphp

            <!-- Imagem principal com otimização -->
            {!! \App\Helpers\ImageHelper::picture($imagePath, $imageAlt, 'img-1', 'medium') !!}

            @if (isset($product->images[1]))
                @php
                    $image2Path = $product->images[1]->file;
                    $image2Alt = $product->images[1]->alt ?? $product->product_title;
                @endphp

                <!-- Segunda imagem com otimização -->
                {!! \App\Helpers\ImageHelper::picture($image2Path, $image2Alt, 'img-2', 'medium') !!}
            @endif
        @else
            <img class="img-1" src="{{ asset('template/images/sem-imagem.png') }}" alt="Sem imagem" loading="lazy">
            <img class="img-2" src="{{ asset('template/images/sem-imagem.png') }}" alt="Sem imagem" loading="lazy">
        @endif

        <!-- Overlay -->
        <div class="overlay">
            <div class="position-center-center">
                <div class="inn">
                    @if (count($product->images) > 0)
                        <a href="{{ \App\Helpers\ImageHelper::large($product->images[0]->file) }}" data-lighter>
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
    <div class="item-name">
        <a title="{{ $product->product_title }}"
            href="{{ route('home', $product->product_slug) }}">
            {{ mb_strimwidth($product->product_title, 0, 17) }}{{ Str::of($product->product_title)->length() > 17 ? '...' : '' }}
        </a>
        <p>{{ $product->category->category_title }}</p>
    </div>
</div>

