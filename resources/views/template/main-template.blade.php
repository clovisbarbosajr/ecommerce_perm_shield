<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="M_Adnan">
    <title>Permshield - Luxury Flooring</title>

    <!-- SLIDER REVOLUTION 4.x CSS SETTINGS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/rs-plugin/css/settings.css') }}" media="screen" />

    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('template/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('template/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('template/css/ionicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/responsive.css') }}" rel="stylesheet">

    <!-- JavaScripts -->
    <script src="{{ asset('template/js/modernizr.js') }}"></script>

    <!-- Online Fonts -->
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Playfair+Display:400,700,900' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        @media only screen and (max-width: 320px) {
            /* Ajustes header */

            /* Ajustes Slider */
            .tp-splitted {
                font-size: 25px;
            }

            .tp-caption {
                font-size: 10px !important;
                margin-left: 10px !important;
            }

            .tp-caption .btn {
                font-size: 40px;
                padding: 40px;
                margin-left: 10px !important;
            }

            /* Custom hero */

            .custom-hero {
                display: none;
            }

            #mp-tp-caption-main-text {
                font-size: 1000px !important;
            }
        }
    </style>

    @stack('css')

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->

</head>

<body>

    <!-- LOADER -->
    <div id="loader">
        <div class="position-center-center">
            <div class="ldr"></div>
        </div>
    </div>

    <!-- Wrap -->
    <div id="wrap">

        @component('template.components.header')
        @endcomponent

        @yield('content')

        <!-- News Letter -->
        <section class="news-letter padding-top-150 padding-bottom-150">
            <div class="container">
                <div class="heading light-head text-center margin-bottom-30">
                    <h4>SIGN Up For Our NewsLetter</h4>
                    <span style="color: #aaa;">Stay in the loop! Sign up for our newsletter now and never miss out on
                        the latest updates, offers, and news. Join today! </span>
                </div>
                <form
                    action="https://zapsupplies.us18.list-manage.com/subscribe/post?u=ee3eaa130e444e72248e448fe&amp;id=ab57a57ec4&amp;f_id=00c408e1f0"
                    method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate"
                    target="_self" novalidate="">
                    <input type="email" name="EMAIL" class="required email" id="mce-EMAIL" required=""
                        value="" placeholder="Enter your email address">
                    <input type="hidden" name="tags" value="2274208,2274209,2274210">
                    <button name="subscribe" id="mc-embedded-subscribe" type="submit" value="Subscribe">SEND
                        ME</button>
                </form>
            </div>
        </section>
    </div>

    <!--======= FOOTER =========-->
    <footer>
        <div class="container">

            <!-- ABOUT Location -->
            <div class="col-md-3">
                <div class="about-footer">
                    <a href="{{ route('home') }}">
                        <img class="margin-bottom-30" src="{{ asset('template/images/logos/logo-reduzida.png') }}"
                            style="width: 180px;" alt="">
                    </a>
                    <p><i class="icon-pointer"></i> 1800 N Powerline Rd #5, <br>
                        Pompano Beach, FL 33069</p>
                    <p><i class="icon-call-end"></i> <a style="color: #999!important;" href="tel:+1 (954) 586-4535">+1 (954) 586-4535</a></p>
                    <p><i class="icon-envelope"></i> info@permshield.com</p>
                </div>
            </div>

            <!-- HELPFUL LINKS -->
            <div class="col-md-3">
                <h6>VIEW RESOURCES</h6>
                <ul class="link">
                    <li><a href="{{ route('pages.all', 'register-your-purchase') }}"> Warranty Registration</a></li>
                    <li><a href="{{ route('pages.all', 'where-to-buy') }}"> Where To Buy</a></li>
                    <li><a href="{{ route('pages.all', 'visualizer') }}"> Visualizer</a></li>
                    <li><a href="{{ route('pages.all', 'installation-maintenance') }}"> Installation & Maintenance</a>
                    </li>
                    <li><a href="{{ route('pages.all', 'flooring-faqs') }}"> Flooring FAQs</a></li>
                    <li><a href="{{ route('pages.all', 'technical-documents') }}"> Technical Documents</a></li>
                    <li><a href="{{ route('pages.all', 'digital-catalog') }}"> Digital Catalog </a></li>
                    <li><a href="{{ route('pages.all', 'type-form') }}"> Become a Dealer </a></li>
                </ul>
            </div>

            <!-- SHOP -->
            <div class="col-md-3">
                <h6>PRODUCTS</h6>
                <ul class="link">
                    @foreach ($globalCategories as $category)
                        <li><a href="{{ route('product.all') }}?category={{ $category->category_slug }}">
                                {{ $category->category_title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- MY ACCOUNT -->
            <div class="col-md-3">
                <h6>Connect With Us</h6>
                <ul class="link">
                    <li style="margin-top: 20px;">
                        <a target="_blank" href="https://www.facebook.com/permshield"><i
                                style="margin-right: 5px; margin-top: 5px;"
                                class="fa-brands fa-square-facebook fa-3x"></i>Facebook</a>
                    </li>
                    <li style="margin-top: 20px;">
                        <a target="_blank" href="https://www.instagram.com/permshield"><i
                                style="margin-right: 5px; margin-top: 5px;"
                                class="fa-brands fa-square-instagram fa-3x"></i> Instagram</a>
                    </li>
                    <li style="margin-top: 20px;">
                        <a target="_blank" href="https://www.pinterest.com/permshield/"> <i
                                style="margin-right: 5px; margin-top: 5px;"
                                class="fa-brands fa-square-pinterest fa-3x"></i>Pinterest</a>
                    </li>
                    <li>
                        <div class="padding-top-50">
                            <div style="">
                                <img width="100px"
                                    src="{{ asset('template/images/newslatter/FloorScoreIcon.png') }}"
                                    alt="">
                                <img width="100px"
                                    src="{{ asset('template/images/newslatter/GREENGUARD_Gold_cs5_Green.png') }}"
                                    alt="">
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Rights -->

            <div class="rights">
                <p>© {{ date('Y') }} Permshield All right reserved. </p>
                <p>Lovingly developed by <a style="color: #fff;" class="link" href="http://bckcode.com.br"
                        target="_blank">BCKCode</a></p>
                <div class="scroll"> <a href="#wrap" class="go-up"><i class="lnr lnr-arrow-up"></i></a> </div>
            </div>
        </div>
    </footer>

    <!--======= RIGHTS =========-->

    </div>

    <script>
        const cart_url = '{{ URL::to('/carrinho') }}'
        let base_site_storage = '{{ URL::to('/') }}/storage/'
    </script>
    <script src="{{ asset('template/js/jquery-1.11.3.min.js') }}"></script>
    <script src="{{ asset('template/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/js/own-menu.js') }}"></script>
    <script src="{{ asset('template/js/jquery.lighter.js') }}"></script>
    <script src="{{ asset('template/js/owl.carousel.min.js') }}"></script>

    <!-- SLIDER REVOLUTION 4.x SCRIPTS  -->
    <script type="text/javascript" src="{{ asset('template/rs-plugin/js/jquery.tp.t.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('template/rs-plugin/js/jquery.tp.min.js') }}"></script>
    <script src="{{ asset('template/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    {{-- <script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
    <div class="elfsight-app-08d7cebc-b5f9-47d8-be84-e72de24ac035" data-elfsight-app-lazy></div> --}}

    @stack('javascript')
</body>

</html>
