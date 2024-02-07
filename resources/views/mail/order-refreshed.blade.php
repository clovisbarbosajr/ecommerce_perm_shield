@extends('mail.template')

@section('content')
    <p>Olá, {{ $customer->customer_name }}!</p>
    <p>O seu pedido #{{ $id }} foi atualizado!</p>
    <p>Acesse sua conta para ver os detalhes do seu pedido.</p>
    <a style="" href="{{ route('customer.order', $id) }}" target="_blank">Ver Pedido</a>
@endsection
