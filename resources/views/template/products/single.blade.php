@extends('template.main-template')

@section('content')
<div class="custom-hero"></div>
    <!-- Popular Products -->
    <section class="padding-top-100 padding-bottom-100">
        <div class="container">

            <!-- SHOP DETAIL -->
            <div class="shop-detail">
                <div class="row">

                    <!-- Popular Images Slider -->
                    <div class="col-md-7">

                        <!-- Images Slider -->
                        <div class="images-slider">
                            <ul class="slides">
                                @foreach ($product->images as $image)
                                    <li data-thumb="{{ asset('storage/'.$image->file) }}"> <img class="img-responsive"
                                    src="{{ asset('storage/'.$image->file) }}" alt=""> </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- COntent -->
                    <div class="col-md-5">
                        <h4>{{ $product->product_title }}</h4>
                        {{-- <span class="price"><small>$</small>299</span> --}}

                        <!-- Sale Tags -->
                        {{-- <div class="on-sale"> </div> --}}
                        <ul class="item-owner">
                            <li>Category :<span> {{ $product->category->category_title }}</span></li>
                            <li>slug:<span> {{ $product->product_slug }}</span></li>
                        </ul>

                        <!-- Item Detail -->
                        <p>{{ $product->long_description }}</p>

                        <!-- Short By -->
                        <div class="some-info">
                            <ul class="row margin-top-30">
                                <li class="col-xs-4">
                                    <div class="quinty">
                                        <!-- QTY -->
                                        <select class="selectpicker" disabled>
                                            <option>1</option>
                                        </select>
                                    </div>
                                </li>

                                {{-- @foreach ($product->variations as $variation)

                                    <div class="row" style="margin-left: 15px;">
                                        @if (view()->exists('template.components.variations.'.Str::slug($variation->variation_title)))
                                            @component('template.components.variations.'.Str::slug($variation->variation_title), ['options' => $variation->options, 'variation' => $variation])

                                            @endcomponent
                                        @else
                                        @component('template.components.variations.variation', ['options' => $variation->options, 'variation' => $variation])

                                        @endcomponent
                                        @endif
                                    </div>

                                @endforeach --}}
                                <input type="hidden" name="idp" value="{{ $product->id }}">
                                @csrf
                                <!-- ORDER SAMPLE -->
                                <li class="col-xs-12"> <button id="add_to_cart_button" class="btn">Order Sample</button> </li>

                                <!-- LIKE -->
                                <li class="col-xs-12">
                                    <a href="{{ route('pages.all', 'visualizer') }}" class="view-in-your-home">View in Your Room</a>
                                </li>
                            </ul>

                            <!-- INFOMATION -->
                            <div class="inner-info">
                                <h6>DELIVERY INFORMATION</h6>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum finibus ligula a
                                    scelerisque gravida. Nullam laoreet tortor ac maximus alique met, consectetur adipiscing
                                    elit. </p>
                                <h6>SHIPPING & RETURNS</h6>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum finibus ligula a
                                    scelerisque gravida. Nullam laoreet tortor ac maximus alique met, consectetur adipiscing
                                    elit. </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--======= PRODUCT DESCRIPTION =========-->
            <div class="item-decribe">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs animate fadeInUp" data-wow-delay="0.4s" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#descr" role="tab"
                            data-toggle="tab">SPECIFICATIONS
                        </a>
                    </li>
                    <li role="presentation">
                        <a href="#review" role="tab" data-toggle="tab">
                            REVIEW (03)

                        </a></li>
                    <li role="presentation">
                        <a href="#tags" role="tab" data-toggle="tab">
                            RESOURCES
                        </a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content animate fadeInUp" data-wow-delay="0.4s">
                    <!-- DESCRIPTION -->
                    <div role="tabpanel" class="tab-pane fade in active" id="descr">

                        @component('template.components.products.product_specs', ['specs' => $product->specifications])

                        @endcomponent

                    </div>

                    <!-- REVIEW -->
                    <div role="tabpanel" class="tab-pane fade" id="review">
                        <h6>3 REVIEWS FOR SHIP YOUR IDEA</h6>

                        <!-- REVIEW PEOPLE 1 -->
                        <div class="media">
                            <div class="media-left">
                                <!--  Image -->
                                <div class="avatar"> <a href="#"> <img class="media-object" src="images/avatar-1.jpg"
                                            alt=""> </a> </div>
                            </div>
                            <!--  Details -->
                            <div class="media-body">
                                <p class="font-playfair">“Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                                    eiusmod tempor incididunt ut
                                    labore et dolore magna aliqua.”</p>
                                <h6>TYRION LANNISTER <span class="pull-right">MAY 10, 2016</span> </h6>
                            </div>
                        </div>

                        <!-- REVIEW PEOPLE 1 -->

                        <div class="media">
                            <div class="media-left">
                                <!--  Image -->
                                <div class="avatar"> <a href="#"> <img class="media-object"
                                            src="images/avatar-2.jpg" alt=""> </a> </div>
                            </div>
                            <!--  Details -->
                            <div class="media-body">
                                <p class="font-playfair">“Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                                    eiusmod tempor incididunt ut
                                    labore et dolore magna aliqua.”</p>
                                <h6>TYRION LANNISTER <span class="pull-right">MAY 10, 2016</span> </h6>
                            </div>
                        </div>

                        <!-- ADD REVIEW -->
                        <h6 class="margin-t-40">ADD REVIEW</h6>
                        <form>
                            <ul class="row">
                                <li class="col-sm-6">
                                    <label> *NAME
                                        <input type="text" value="" placeholder="">
                                    </label>
                                </li>
                                <li class="col-sm-6">
                                    <label> *EMAIL
                                        <input type="email" value="" placeholder="">
                                    </label>
                                </li>
                                <li class="col-sm-12">
                                    <label> *YOUR REVIEW
                                        <textarea></textarea>
                                    </label>
                                </li>
                                <li class="col-sm-6">
                                    <!-- Rating Stars -->
                                    <div class="stars"> <span>YOUR RATING</span> <i class="fa fa-star"></i><i
                                            class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                            class="fa fa-star"></i></div>
                                </li>
                                <li class="col-sm-6">
                                    <button type="submit" class="btn btn-dark btn-small pull-right no-margin">POST
                                        REVIEW</button>
                                </li>
                            </ul>
                        </form>
                    </div>

                    <!-- TAGS -->
                    <div role="tabpanel" class="tab-pane fade" id="tags">
                        @component('template.components.products.product_resources', ['resources' => $product->resources])

                        @endcomponent
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('javascript')
    <script src="{{ asset('shop/js/cart.js') }}"></script>
    <script>
        let base_site_storage = '{{URL::to("/")}}/storage/'
        cart.init()
    </script>
@endpush
