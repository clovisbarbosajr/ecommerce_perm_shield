@extends('mail.template')

@section('title', 'New Sample Request')
@section('subtitle', 'A new sample request has been created by the website')

@section('content')
<div class="info-card">
    <h2 class="card-title">
        <i class="fas fa-shopping-bag"></i>
        Sample Request Details
    </h2>

    <div class="text-center mb-20">
        <h1 style="font-size: 19px; color: #495057;">New sample request</h1>
        <p class="text-justify mt-15">Hello, admin!</p>
        <p class="text-justify mt-15">A new sample request has been created by the website</p>
    </div>

    <div class="field">
        <div class="field-icon">
            <i class="fas fa-hashtag"></i>
        </div>
        <div class="field-content">
            <div class="field-label">Request ID</div>
            <div class="field-value">{{ $saleData->id }}</div>
        </div>
    </div>

    <div class="field">
        <div class="field-icon">
            <i class="fas fa-user"></i>
        </div>
        <div class="field-content">
            <div class="field-label">Customer Name</div>
            <div class="field-value">{{ $customerData->customer_name }}</div>
        </div>
    </div>

    <div class="field">
        <div class="field-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="field-content">
            <div class="field-label">Customer Email</div>
            <div class="field-value">{{ $customerData->email }}</div>
        </div>
    </div>
</div>

<div class="text-center mt-35">
    <a href="{{ route('admin.sales.view', $saleData->id) }}" class="btn">
        <i class="fas fa-eye"></i> View Full Request
    </a>
</div>
@endsection

@section('footer-text', 'This sample request notification was sent by PermShield. Please review the request details above.')
