@extends('template.main-template')

@section('content')
    <!--======= HOME MAIN SLIDER =========-->
    <section class="home-slider">

        <!-- SLIDE Start -->
        <div class="tp-banner-container">
            <div class="tp-banner">
                <ul>
                    <!-- SLIDE  -->
                    <li data-transition="random" data-slotamount="7" data-masterspeed="300" data-saveperformance="off">
                        <!-- MAIN IMAGE -->
                        <img src="{{ asset('template/images/banners/pismo-banner.png') }}" alt="slider"
                            data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat">
                        <!-- LAYERS -->

                        <!-- LAYER NR. 1 -->
                        <div class="tp-caption font-playfair sfb tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="-200" data-speed="800" data-start="500"
                            data-easing="Power3.easeInOut" data-splitin="none" data-splitout="none" data-elementdelay="0.1"
                            data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 7; font-size:18px; color:#fff; max-width: auto; max-height: auto; white-space: nowrap;">
                            WATERPROOF. KID PROOF. PET PROOF. SCRATCHPROOF</div>

                        <!-- LAYER NR. 2 -->
                        <!-- <div class="tp-caption sfl font-extra-bold tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="-120" data-speed="800" data-start="800"
                            data-easing="Power3.easeInOut" data-splitin="none" data-splitout="none"
                            data-elementdelay="0.07" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 6; font-size:80px; color:#fff; text-transform:uppercase; white-space: nowrap;">
                            <small class="font-regular"></small>
                        </div> -->

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption sfr font-extra-bold tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="0" data-speed="800" data-start="800"
                            data-easing="Power3.easeInOut" data-splitin="chars" data-splitout="none"
                            data-elementdelay="0.07" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 6; font-size:120px; color:#fff; text-transform:uppercase; white-space: nowrap;">
                            Meet Permshield</div>

                        <!-- LAYER NR. 2 -->
                        <!-- <div class="tp-caption sfr font-extra-bold tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="110" data-speed="800" data-start="1300"
                            data-easing="Power3.easeInOut" data-splitin="chars" data-splitout="none"
                            data-elementdelay="0.07" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 6; font-size:120px; color:#fff; text-transform:uppercase; white-space: nowrap;">
                            Permshield </div> -->

                        <!-- LAYER NR. 4 -->
                        <div class="tp-caption lfb tp-resizeme" data-x="left" data-hoffset="0" data-y="center"
                            data-voffset="240" data-speed="800" data-start="2200" data-easing="Power3.easeInOut"
                            data-elementdelay="0.1" data-endelementdelay="0.1" data-endspeed="300" data-scrolloffset="0"
                            style="z-index: 8;"><a href="{{ route('product.all') }}" class="btn" style="background-color: #1b1f49;">All
                                Products</a> </div>
                    </li>

                    <!-- SLIDE  -->
                    <li data-transition="random" data-slotamount="7" data-masterspeed="300" data-saveperformance="off">
                        <!-- MAIN IMAGE -->
                        <img src="{{ asset('template/images/banners/banner-2-1.png') }}" alt="slider"
                            data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat">
                        <!-- LAYERS -->

                        <!-- LAYER NR. 1 -->
                        <div class="tp-caption font-playfair sfb tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="-200" data-speed="800" data-start="500"
                            data-easing="Power3.easeInOut" data-splitin="none" data-splitout="none"
                            data-elementdelay="0.1" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 7; font-size:18px; color:#fff; max-width: auto; max-height: auto; white-space: nowrap;">
                            OUR FLOOR. YOUR HOME</div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption sfl font-extra-bold tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="-120" data-speed="800" data-start="800"
                            data-easing="Power3.easeInOut" data-splitin="none" data-splitout="none"
                            data-elementdelay="0.07" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 6; font-size:80px; color:#fff; text-transform:uppercase; white-space: nowrap;">
                            <small class="font-regular"></small>
                        </div>

                        <!-- LAYER NR. 2 -->
                        <div class="tp-caption sfr font-extra-bold tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="0" data-speed="800" data-start="800"
                            data-easing="Power3.easeInOut" data-splitin="chars" data-splitout="none"
                            data-elementdelay="0.07" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 6; font-size:120px; color:#fff; text-transform:uppercase; white-space: nowrap;">
                            Visualizer </div>

                        <!-- LAYER NR. 2 -->
                        <!-- <div class="tp-caption sfr font-extra-bold tp-resizeme" data-x="left" data-hoffset="0"
                            data-y="center" data-voffset="110" data-speed="800" data-start="1300"
                            data-easing="Power3.easeInOut" data-splitin="chars" data-splitout="none"
                            data-elementdelay="0.07" data-endelementdelay="0.1" data-endspeed="300"
                            style="z-index: 6; font-size:120px; color:#fff; text-transform:uppercase; white-space: nowrap;">
                            cycle </div> -->

                        <!-- LAYER NR. 4 -->
                        <div class="tp-caption lfb tp-resizeme" data-x="left" data-hoffset="0" data-y="center"
                            data-voffset="240" data-speed="800" data-start="2200" data-easing="Power3.easeInOut"
                            data-elementdelay="0.1" data-endelementdelay="0.1" data-endspeed="300" data-scrolloffset="0"
                            style="z-index: 8;"><a href="{{ route('pages.all', 'visualizer') }}" class="btn" style="background-color: #1b1f49;">See
                                it in my Room</a> </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <div id="content">

        <section class="cultur-block" style="margin-bottom: 50px;">
            <ul>
                <li> <img src="{{ asset('template/images/subslider/subslider-1.png') }}" alt=""> </li>
                <li> <img src="{{ asset('template/images/subslider/subslider-2.png') }}" alt=""> </li>
                <li> <img src="{{ asset('template/images/subslider/subslider-3.jpg') }}" alt=""> </li>
            </ul>

            <!-- Culture Text -->
            <div class="position-center-center">
                <div class="container">
                    <div class="col-sm-6 center-block">
                        <!-- <h4>New Arrival</h4>
                  <p>Phasellus lacinia fermentutm bibendum. Interdum et malante ipuctus non. Nulla lacinia,
                    eros vel fermentum consectetur, ris dolor in ex. </p> -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Top Shop Feature  -->
        <div class="top-shop-feature">
            <div class="container">
                <div class="heading text-center">
                    <h4>UNIQUE COMBINATION OF DESIGN, DURABILITY, AND SIMPLICITY</h4>
                    <span>Permshield carries 100% waterproof, kid-proof, pet-proof luxury vinyl planks that fit
                        beautifully in your home. Our products are designed to show off your style while maintaining
                        all sustainability standards that promote the planet’s well-being and your own.</span>
                </div>

                <div class="row" style="margin-top: -50px;">
                    <div class="col-sm-4">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <img src="{{ asset('template/images/collections/lite.jpg') }}" style="width: 100%;"
                                alt="">
                            <h5>LITE COLLECTION</h5>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <img src="{{ asset('template/images/collections/one-plus.jpg') }}" style="width: 100%;"
                                alt="">
                            <h5>ONE PLUS COLLECTION</h5>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <img src="{{ asset('template/images/collections/xl.jpg') }}" style="width: 100%;"
                                alt="">
                            <h5>XL COLLECTION</h5>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Popular Products -->
        <section class="padding-top-150 padding-bottom-150">
            <div class="container">

                <!-- Main Heading -->
                <div class="heading text-center">
                    <h4>Shop By Color</h4>
                    <span>Browse styles by popular colorways to find floors that complement your furniture and
                        decor.</span>
                </div>

                <!-- Popular Item Slide -->
                <div class="arrival-block">
                    <div class="item">
                        <img class="img-1" src="{{ asset('template/images/store-images/White.jpg') }}" alt="">
                        <img class="img-2" src="{{ asset('template/images/store-images/White.jpg') }}" alt="">
                        <div class="overlay">

                        </div>
                        <div class="item-name">
                            <a href="{{ route('product.all') }}?color=White">White</a>
                        </div>
                    </div>

                    <div class="item">
                        <img class="img-1" src="{{ asset('template/images/store-images/Tan.jpg') }}" alt="">
                        <img class="img-2" src="{{ asset('template/images/store-images/Tan.jpg') }}" alt="">
                        <div class="overlay">

                        </div>
                        <div class="item-name">
                            <a href="{{ route('product.all') }}?color=Tan">Tan</a>
                        </div>
                    </div>

                    <div class="item">
                        <img class="img-1" src="{{ asset('template/images/store-images/Grey.jpg') }}" alt="">
                        <img class="img-2" src="{{ asset('template/images/store-images/Grey.jpg') }}" alt="">
                        <div class="overlay">

                        </div>
                        <div class="item-name">
                            <a href="{{ route('product.all') }}?color=Grey">Grey </a>
                        </div>
                    </div>

                    <div class="item">
                        <img class="img-1" src="{{ asset('template/images/store-images/Brown.jpg') }}" alt="">
                        <img class="img-2" src="{{ asset('template/images/store-images/Brown.jpg') }}" alt="">
                        <div class="overlay">

                        </div>
                        <div class="item-name">
                            <a href="{{ route('product.all') }}?color=Brown">Brown </a>
                        </div>
                    </div>

                    <div class="item">
                        <img class="img-1" src="{{ asset('template/images/store-images/Black.jpg') }}" alt="">
                        <img class="img-2" src="{{ asset('template/images/store-images/Black.jpg') }}" alt="">
                        <div class="overlay">

                        </div>
                        <div class="item-name">
                            <a href="{{ route('product.all') }}?color=Black">Black </a>
                        </div>
                    </div>
                </div>
        </section>

        <!-- Popular Products -->
        <section class="padding-top-50 padding-bottom-150">
            <div class="container">

                <!-- Main Heading -->
                <div class="heading text-center">
                    <h4 class="">TRENDING COLORS</h4>
                    <span>&nbsp;</span>
                </div>

                <!-- Popular Item Slide -->
                <div class="papular-block block-slide">

                    <!-- Item -->
                    <div class="item">
                        <!-- Item img -->
                        <div class="item-img"> <img class="img-2"
                                src="{{ asset('template/images/products/mocha-floor.png') }}" alt="">
                            <img class="img-1" src="{{ asset('template/images/products/mocha.png') }}" alt="">
                            <!-- Overlay -->
                            <div class="overlay">
                                <div class="position-center-center">
                                    <div class="inn"><a href="#" data-lighter><i class="icon-magnifier"></i></a>
                                        <a href="#."><i class="icon-basket"></i></a> <a href="#."><i
                                                class="icon-heart"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <!-- Item Name -->
                        <div class="item-name"> <a href="#.">Mocha</a>
                            <!-- <p>Lorem ipsum dolor sit amet</p> -->
                        </div>
                        <!-- Price -->
                        <!-- <span class="price"><small>$</small>299</span>  -->
                    </div>

                    <!-- Item -->
                    <div class="item">
                        <!-- Item img -->
                        <div class="item-img"> <img class="img-2" src="./images/products/natural-oak-floor.png"
                                alt=""> <img class="img-1" src="./images/products/natural-oak.png"
                                alt="">
                            <!-- Overlay -->
                            <div class="overlay">
                                <div class="position-center-center">
                                    <div class="inn"><a href="images/product-2.jpg" data-lighter><i
                                                class="icon-magnifier"></i></a> <a href="#."><i
                                                class="icon-basket"></i></a> <a href="#."><i
                                                class="icon-heart"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <!-- Item Name -->
                        <div class="item-name"> <a href="#.">Natural Oak</a>
                            <!-- <p>Lorem ipsum dolor sit amet</p> -->
                        </div>
                        <!-- Price -->
                        <!-- <span class="price"><small>$</small>299</span>  -->
                    </div>

                    <!-- Item -->
                    <div class="item">
                        <!-- Item img -->
                        <div class="item-img"> <img class="img-2" src="./images/products/sand-dunes-floor.png"
                                alt=""> <img class="img-1" src="./images/products/sand-dunes.png"
                                alt="">
                            <!-- Overlay -->
                            <div class="overlay">
                                <div class="position-center-center">
                                    <div class="inn"><a href="images/product-3.jpg" data-lighter><i
                                                class="icon-magnifier"></i></a> <a href="#."><i
                                                class="icon-basket"></i></a> <a href="#."><i
                                                class="icon-heart"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <!-- Item Name -->
                        <div class="item-name"> <a href="#.">Sand Sunes</a>
                            <!-- <p>Lorem ipsum dolor sit amet</p> -->
                        </div>
                        <!-- Price -->
                        <!-- <span class="price"><small>$</small>299</span>  -->
                    </div>

                    <!-- Item -->
                    <div class="item">
                        <!-- Item img -->
                        <div class="item-img"> <img class="img-1" src="images/product-4.jpg" alt=""> <img
                                class="img-2" src="images/product-2.jpg" alt="">
                            <!-- Overlay -->
                            <div class="overlay">
                                <div class="position-center-center">
                                    <div class="inn"><a href="images/product-4.jpg" data-lighter><i
                                                class="icon-magnifier"></i></a> <a href="#."><i
                                                class="icon-basket"></i></a> <a href="#."><i
                                                class="icon-heart"></i></a></div>
                                </div>
                            </div>
                        </div>
                        <!-- Item Name -->
                        <div class="item-name"> <a href="#.">Example</a>
                            <!-- <p>Lorem ipsum dolor sit amet</p> -->
                        </div>
                        <!-- Price -->
                        <!-- <span class="price"><small>$</small>299</span>  -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Knowledge Share -->
        <section class="light-gray-bg padding-top-150 padding-bottom-150">
            <div class="container">

                <!-- Main Heading -->
                <div class="heading text-center">
                    <h4>FEATURES THAT MATTER</h4>
                    <span>Permshield features a rigid SPC core, a thick wear layer, a ceramic bead scratch resistant
                        coating, a pre-attached IXPE underlayment, and so much more. Also, all of our flooring have
                        key certifications like FloorScore and GreenGuard Gold to guarantee clean air that's safe
                        for everyone wherever they are installed.</span>
                </div>
                <div class="row" style="display: flex; align-items: center; justify-content: center;">
                    <a href="#." class="btn"
                        style="background-color: rgb(27, 31, 73); transition: all 0.4s ease-in-out 0s; min-height: 0px; min-width: 0px; line-height: 46px; border-width: 0px; margin-top: -15px; padding: 5px 50px; letter-spacing: 1px; font-size: 18px;">
                        Technical Documents
                    </a>
                </div>
            </div>
        </section>

        <section class="padding-top-50 padding-bottom-50">
            <div class="container">
                <div class="row">
                    <div class="col-sm-4">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <img src="{{ asset('template/images/view-in-my-room.jpg') }}" style="width: 100%;"
                                alt="">
                            <h5><a target="_blank" href="{{ route('pages.all', 'visualizer') }}">View In My Room</a></h5>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <img src="{{ asset('template/images/order-my-samples.jpg') }}" style="width: 100%;"
                                alt="">
                            <h5>Order My Samples</h5>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <img src="{{ asset('template/images/stair-renewal.jpg') }}" style="width: 100%;"
                                alt="">
                            <h5>Stair Renewal</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About -->
        <section class="small-about padding-top-150 padding-bottom-150">
            <div class="container">

                <!-- Main Heading -->
                <div class="heading text-center">
                    <h4>about permshield</h4>
                    <p>We started with a simple mission: to make floor shopping easy. Our goal is to improve the way you
                        shop for, install, clean and live on your new floors. Now's the time to update your floors!</p>
                </div>

                <!-- Social Icons -->
                <ul class="social_icons">
                    <li><a target="_blank" href="https://www.facebook.com/permshield"><i
                                class="icon-social-facebook"></i></a></li>
                    <li><a target="_blank" href="https://www.instagram.com/permshield"><i
                                class="fa-brands fa-instagram"></i></a></li>
                    <li><a target="_blank" href="https://www.pinterest.com/permshield/"><i
                                class="fa-brands fa-pinterest-p"></i></a></li>
                </ul>
            </div>
        </section>

        <!-- News Letter -->
        <!-- <section class="news-letter style-2 padding-top-150 padding-bottom-150">
            <div class="container">
                <div class="heading light-head text-center margin-bottom-30">
                    <h4>NEWSLETTER</h4>
                    <span>Phasellus lacinia fermentum bibendum. Interdum et malesuada fames ac ante ipsumien lacus,
                        eu posuere odi </span>
                </div>
                <form>
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit">SEND ME</button>
                </form>
            </div>
        </section> -->
    </div>
@endsection
