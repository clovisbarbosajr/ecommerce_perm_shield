@extends('mail.template')

@section('content')
    <p>Hello, {{ $customer->customer_name }}!</p>
    <p>Your Order #{{ $id }} has beem updated!</p>
    <p>Access your account to see the order detaild.</p>
    <a style="" href="{{ route('customer.order', $id) }}" target="_blank">See Order</a>
@endsection
