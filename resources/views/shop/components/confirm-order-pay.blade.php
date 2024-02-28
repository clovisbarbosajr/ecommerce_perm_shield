{{-- <h1 class="title-area">Conferir pedido</h1> --}}
<div class="secondary-content">
    <div class="product-items-loop">
        @foreach ($cart as $cItem)
            @include('shop.components.loops.product-confirm')
        @endforeach
    </div>

    <div class="secondary-bottom">
        <div class="totals-area">
            <div>
                <span class="value-title">Subtotal: </span><span class="value" id="subtotal"> {{ formatMoney($orderResum->value_purchase, true) }}</span>
            </div>
            <div>
                <span class="value-title">Frete: </span><span class="value" id="shipping"> {{ formatMoney($orderResum->value_shipping, true) }}</span>
            </div>
            <div class="total-area">
                <span class="value-title">Total:</span> <span class="total" id="total">{{ formatMoney($orderResum->value_total, true) }}</span>
            </div>
        </div>
    </div>

</div>

@push('js')
    <script src="{{ asset('shop/js/confirm-order.js') }}"></script>
    <script>
        // confirmOrder.init()
    </script>
@endpush
