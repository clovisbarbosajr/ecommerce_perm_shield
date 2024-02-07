<section class="header">
    <a href="{{ route('home') }}">
        <img class="logo" src="{{ asset('shop/images/header/logo-branca.png') }}" alt="">
    </a>
</section>
<section class="main-menu">
    <div class="links">
            <div>
                <a href="{{ route('home') }}">Início</a>
            </div>
            <div class="controls">
                <div class="auth">
                    <a href="{{ route('customer.login') }}">Minha conta</a>
                </div>
                {{-- <button id="search_button"><i class="fas fa-search"></i></button> --}}
                <button id="cart_button">
                    <a href="{{ route('cart.index') }}">
                        <div class="cart_icons">
                            <i class="fas fa-shopping-cart"></i>
                            <div class="cart-qt">{{ Cart::count() }}</div>
                        </div>
                    </a>
                </button>
            </div>
    </div>
    <div class="select_category">
        <select name="category" id="" title="Selecione uma categoria!">
            <option value="">Todas as categorias</option>
        </select>
    </div>
</section>
@push('css')
    <link rel="stylesheet" href="{{ asset('shop/css/header.css') }}">
@endpush
@push('js')
    {{-- <script src="{{ asset('shop/js/main.js') }}"></script> --}}
@endpush
