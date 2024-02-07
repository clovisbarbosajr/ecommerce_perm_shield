<div class="cart-item">
    <div class="product-img">
        @if (count($cartItem->productData->images) > 0)
            <img src="{{ Storage::url($cartItem->productData->images[0]->file) }}" alt="">
        @else
            <img src="{{ asset('shop/images/products/no-image.png') }}" alt="Produto sem imagem">
        @endif
    </div>
    <div class="product-middle">
        <span class="product-title">{{ $cartItem->name }}</span>
        <span class="brand">&nbsp;</span>
        <div class="variations">
            @foreach ($cartItem->options as $key => $value)
                <span>+ {{$key}}: {{ $value }}</span>
            @endforeach
        </div>
        <span class="product-item-subtotal">{{formatMoney(($cartItem->price) , true)}}</span>
        <div class="cart-qt">
            <button onclick="cart.decrementProductQty(this)">-</button>
            <input type="number" min="1" value="{{ $cartItem->qty }}">
            <button onclick="cart.incrementProductQty(this)">+</button>
            <input type="hidden" name="rowId" value="{{ $cartItem->rowId }}">
        </div>
        <span class="product-item-subtotal">{{formatMoney(($cartItem->price * $cartItem->qty) , true)}}</span>
    </div>
    <div class="product-actions">
        <i class="fas fa-trash" onclick="cart.removeProductFromCart(this)"></i>
    </div>
</div>
