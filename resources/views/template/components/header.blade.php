<!-- header -->
<header class="header-1 light-head">
    <div class="sticky">
        <div class="container">

            <!-- Logo -->
            <div class="logo"> <a href="{{ route('home') }}"><img class="img-responsive"
                        src="{{ asset('template/images/logos/logo-reduzida.png') }}" alt="" style="width:180px;"></a>
            </div>
            <nav class="navbar ownmenu">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#nav-open-btn" aria-expanded="false"> <span class="sr-only">Toggle
                            navigation</span> <span class="icon-bar"><i class="fa fa-navicon"></i></span>
                    </button>
                </div>

                <!-- NAV -->
                <div class="collapse navbar-collapse" id="nav-open-btn">
                    <ul class="nav">
                        <li class="dropdown"> <a href="{{ route('product.all') }}" class="dropdown-toggle">Products</a>
                            <ul class="dropdown-menu">
                                @foreach ($globalCategories as $category)
                                    <li>
                                        <a href="{{ route('product.all') }}?category={{ $category->category_slug }}">
                                            {{ $category->category_title }}
                                        </a>
                                    </li>
                                    @if ($category->childs)
                                        @foreach ($category->childs as $child)
                                            <li style="margin-left: 15px">
                                                <a
                                                    href="{{ route('product.all') }}?category={{ $child->category_slug }}">
                                                    {{ $child->category_title }}
                                                </a>
                                            </li>
                                        @endforeach
                                    @endif
                                @endforeach
                            </ul>
                        </li>

                        <li class="dropdown"> <a href="#." class="dropdown-toggle" data-toggle="dropdown">View
                                Resources</a>
                            <ul class="dropdown-menu">
                                <li> <a href="{{ route('pages.all', 'register-your-purchase') }}">Warranty</a> </li>
                                <li> <a href="{{ route('pages.all', 'installation-maintenance') }}">Installation &Maintenance</a> </li>
                                <li> <a href="{{ route('pages.all', 'flooring-faqs') }}">Flooring FAQs</a></li>
                                <li> <a href="{{ route('pages.all', 'technical-documents') }}">Technical Documents</a></li>
                                <li> <a href="{{ route('pages.all', 'digital-catalog') }}">Digital Catalog</a></li>
                            </ul>
                        </li>

                        <li> <a href="{{ route('pages.all', 'visualizer') }}">Visualizer </a> </li>
                        <li> <a href="{{ route('pages.all', 'where-to-buy') }}">Where to Buy</a> </li>
                        <li> <a href="{{ route('pages.all', 'contact-us') }}">Contact US </a> </li>
                    </ul>
                </div>

                <!-- Nav Right -->
                <div class="nav-right">
                    <ul class="navbar-right">

                        <!-- USER INFO -->
                        <li class="dropdown user-acc">
                            @if (Auth::check())
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"><i
                                        class="icon-user"></i> </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <h6>HELLO, {{ Auth::user()->customer_name }}!</h6>
                                    </li>
                                    <li><a href="{{ route('cart.index') }}">MY CART</a></li>
                                    <li><a href="{{ route('customer.home') }}">MY ORDERS</a></li>
                                    <li><a href="{{ route('customer.logout') }}">LOG OUT</a></li>
                                </ul>
                            @else
                                <a href="{{ route('customer.login') }}" class="dropdown-toggle" role="button">
                                    <i class="icon-user"></i>
                                </a>
                            @endif
                        </li>
                        <!-- USER BASKET -->
                        <li class="dropdown user-basket" id="cart-section"> <a href="#" class="dropdown-toggle"
                                data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"><i
                                    class="icon-basket-loaded"></i> </a>
                            <ul class="dropdown-menu" id="cart-section-list">

                                @foreach (Cart::content() as $cart)
                                    <li>
                                        <div class="media-left">
                                            <div class="cart-img">
                                                <a href="#">
                                                    @if (count($cart->productData->images) > 0)
                                                        <img class="media-object img-responsive"
                                                            src="{{ asset('storage/' . $cart->productData->images[0]->file) }}"
                                                            alt="...">
                                                    @else
                                                        <img />
                                                    @endif
                                                </a>
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            <h6 class="media-heading">{{ $cart->name }}</h6>
                                            <span class="price"></span> <span class="qty">QTY: 01</span>
                                        </div>
                                    </li>
                                @endforeach

                                @if (Cart::content()->count() > 0)
                                    <a style="background-color: #1b1f49 !important; color: #fff!important;"
                                        href="{{ route('cart.index') }}" class="btn">VIEW
                                        SAMPLES</a>
                                @else
                                    <div class="alert alert-warning">Empty Order</div>
                                @endif
                            </ul>
                        </li>

                        <!-- SEARCH BAR -->
                        <li class="dropdown"> <a href="javascript:void(0);" class="search-open"><i
                                    class=" icon-magnifier"></i></a>
                            <div class="search-inside animated bounceInUp"> <i class="icon-close search-close"></i>
                                <div class="search-overlay"></div>
                                <div class="position-center-center">
                                    <div class="search">
                                        <form method="GET" action="{{ route('product.all') }}">
                                            <input name="term" type="search" placeholder="Search Shop">
                                            <button type="submit"><i class="icon-check"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</header>
