{{-- <h1 class="title-area">Conferir pedido</h1> --}}
<div class="secondary-content">
    <div class="product-items-loop">
        @foreach ($cart as $cItem)
            @include('shop.components.loops.product-confirm')
        @endforeach
    </div>

    

</div>

@push('js')
    <script src="{{ asset('shop/js/confirm-order.js') }}"></script>
    <script>
        confirmOrder.init()
    </script>
@endpush
