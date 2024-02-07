@extends('mail.template')

@section('content')
<pre>
    {{-- {{print_r($sale)}} --}}
</pre>
    <h1 style="font-size: 19px; text-align:center;">Recebemos o seu pedido, Alison!!</h1>
    <p style="margin-top: 15px; text-align: justify;">Assim que confirmarmos o pagamento com nosso setor financeiro, começaremos a separar o seu pedido para enviar para você o mais rápido possível!</p>
    <h2 style="font-size: 17px; text-align: center;">Veja o resumo do seu pedido</h2>
    <h3>Itens:</h3>
    <table width="100%" >
        <thead style="margin-top: 15px !important;">
            <tr>
                <th>Produto</th>
                <th></th>
                <th>Preço Unit</th>
                <th>Quant</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->productsSale as $product)
                <tr>
                    <td style="text-align: center">
                        @if (count($product->productData->images) > 0)
                            <img src="{{ asset(Storage::url($product->productData->images[0]->file)) }}" width="50px" alt="">
                        @else
                            <img src="{{ asset('shop/images/products/no-image.png') }}" width="70px" alt="">
                        @endif
                    </td>
                    <td>
                        {{ $product->productData->product_title }} <br>
                        @if ($product->product_variations)
                            @if (count(json_decode($product->product_variations)) > 0)
                                @foreach (json_decode($product->product_variations) as $variation)
                                    {!! $variation !!}
                                @endforeach
                            @endif
                        @endif
                    </td>
                    <td style="text-align: center">{{ formatMoney($product->product_value_unit, true) }}</td>
                    <td style="text-align: center">{{ $product->product_qt }}</td>
                    <td style="text-align: center">{{ formatMoney($product->product_value_subtotal, true) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="display: flex; flex-direction: column; align-items: flex-end;">
        <div>Frete: <strong>{{ formatMoney($sale->value_shipping, true) }}</strong></div>
        <div>Valor Total: <strong>{{ formatMoney($sale->value_total, true) }}</strong></div>
    </div>

    <hr>

    <div style="display: flex; width: 100%;">
        <div style="flex: 1;">
            <h3>Endereço de entrega:</h3>

            <p>
                <strong>{{ $address->address_name }}</strong><br>
                Rua: <strong>{{ $address->street }}</strong>,<br>
                Número: <strong>{{ $address->number }}</strong>,<br>
                Bairro: <strong>{{ $address->neighbourhood }}</strong><br>
                CEP: <strong>{{ $address->zipcode }}</strong><br>
            </p>
        </div>
        <div style=" flex: 1; display: flex; align-items: center; justify-content:center;">
            Metodo de envio: <strong> {{ $sale->shipping_type }}</strong>
        </div>
    </div>

    <p style="text-align: center;">A dopamine agradece a prefência!</p>
@endsection
