@extends('mail.template')

@section('content')
<pre>
    {{-- {{print_r($sale)}} --}}
</pre>
    <h1 style="font-size: 19px; text-align:center;">Your warranty certificate has been issued!!!</h1>
    <p style="margin-top: 15px; text-align: justify;">Hello, {{ $warranty->first_name }}! Your warranty certificate has been issued</p>
    <p style="margin-top: 15px; text-align: justify;">Click the button below or see the email attachments to access your certificate!</p>


    <div style="display: flex; flex-direction: column; align-items: flex-end;">
        {{-- <div>Frete: <strong>{{ formatMoney($sale->value_shipping, true) }}</strong></div> --}}
        {{-- <div>Valor Total: <strong>{{ formatMoney($sale->value_total, true) }}</strong></div> --}}
    </div>

    <hr style="margin-bottom: 35px;">

    <div style="display: flex; width: 100%;">
        <div style="flex: 1; align-items: center; justify-content: center;">
            <a href="{{ asset('storage/'.$warranty->certificate_file) }}" style="background-color: #1b1f49; color: #fff; padding: 25px; margin-bottom: 25px;">View Certificate</a>
        </div>

    </div>

    <p style="text-align: center; margin-top: 40px;">Thank you for your preference!</p>
@endsection
