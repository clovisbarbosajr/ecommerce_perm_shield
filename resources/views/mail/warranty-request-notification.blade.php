@extends('mail.template')

@section('content')
<pre>
    {{-- {{print_r($sale)}} --}}
</pre>
    <h1 style="font-size: 19px; text-align:center;">New warranty request</h1>
    <p style="margin-top: 15px; text-align: justify;">Hello, admin!</p>
    <p style="margin-top: 15px; text-align: justify;">A new warranty certificate was requested via the website form!</p>

    <p>
        <strong>Request ID: {{ $warranty->id }}</strong>
    </p>
    <p>
        <strong>Customer Name:</strong> {{ $warranty->first_name }} {{ $warranty->last_name }}
    </p>
    <p>
        <strong>Address Line 1:</strong> {{ $warranty->address_line_1 }}
    </p>
    <p>
        <strong>Address Line 2:</strong> {{ $warranty->address_line_2 }}
    </p>
    <p>
        <strong>City:</strong> {{ $warranty->city }}
    </p>
    <p>
        <strong>City:</strong> {{ $warranty->state }}
    </p>
    <p>
        <strong>Zipcode:</strong> {{ $warranty->zipcode }}
    </p>
    <p>
        <strong>Store Name:</strong> {{ $warranty->store_name }}
    </p>
    <p>
        <strong>Product :</strong> {{ $warranty->products[0]->product_title }}
    </p>
    <p>
        <strong>Invoice :</strong> Click in View Full Request To See All Details
    </p>


    <div style="display: flex; flex-direction: column; align-items: flex-end;">
        {{-- <div>Frete: <strong>{{ formatMoney($sale->value_shipping, true) }}</strong></div> --}}
        {{-- <div>Valor Total: <strong>{{ formatMoney($sale->value_total, true) }}</strong></div> --}}
    </div>

    <hr style="margin-bottom: 35px;">

    <div style="display: flex; width: 100%;">
        <div style="flex: 1; align-items: center; justify-content: center;">
            <a href="{{ route('admin.warranty.view', $warranty->id) }}" style="background-color: #1b1f49; color: #fff; padding: 25px; margin-bottom: 25px;">View Full Request</a>
        </div>

    </div>
@endsection
