@extends('template.main-template')

@section('content')
    <div class="custom-hero"></div>

    <!-- Popular Products -->
    <section class="shop-page padding-top-100 padding-bottom-100">
        <div class="container">
            <div class="item-display">
                <div class="row">
                    <div class="col-xs-6"> <span class="product-num">Showing 1 of {{count($products)}} products</span> </div>
                </div>
            </div>

            <!-- Popular Item Slide -->
            <div class="papular-block row">

                @foreach ($products as $product)
                    <!-- Item -->
                    <div class="col-md-3">
                        <div class="item">
                            <!-- Item img -->
                            <div class="item-img">
                                @if (count($product->images) > 0)
                                    <img class="img-1" src="{{ asset('storage/' . $product->images[0]->file) }}"
                                        alt="">
                                    @if (isset($product->images[1]))
                                        <img class="img-2"
                                            src="{{ asset('storage/' . $product->images[1]->file) }}"
                                            alt="">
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
                                            <a href="#" onclick="addProduct({{$product->id}})">
                                                <i class="icon-basket"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Item Name -->
                            <div class="item-name"> <a title="{{$product->product_title}}" href="{{ route('product.single', $product->product_slug) }}">{{ mb_strimwidth($product->product_title, 0, 18) }}{{(Str::of($product->product_title)->length() > 18)?'...':''}} </a>
                                <p>{{ $product->category->category_title }}</p>
                            </div>
                            <!-- Price -->
                            {{-- <span class="price"><small>$</small>299</span> --}}
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </section>
@endsection

@push('javascript')

    <script>
        function addProduct(id){
            alert('product add: '+ id)
        }
    </script>

@endpush
