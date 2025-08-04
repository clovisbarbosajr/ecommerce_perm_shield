@extends('mail.template')

@section('title', 'Order Updated')
@section('subtitle', 'Your order has been updated with new information')

@section('content')
<div class="info-card">
    <h2 class="card-title">
        <i class="fas fa-sync-alt"></i>
        Order Update Notification
    </h2>

    <div class="text-center mb-20">
        <h1 style="font-size: 19px; color: #495057;">Hello, {{ $customer->customer_name }}!</h1>
        <p class="text-justify mt-15">Your Order #{{ $id }} has been updated!</p>
        <p class="text-justify mt-15">Access your account to see the order details.</p>
    </div>
</div>

<div class="text-center mt-35">
    <a href="{{ route('customer.order', $id) }}" target="_blank" class="btn">
        <i class="fas fa-eye"></i> See Order
    </a>
</div>
@endsection

@section('footer-text', 'This order update notification was sent by PermShield. For any questions, please contact our support team.')
