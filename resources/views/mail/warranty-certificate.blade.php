@extends('mail.template')

@section('title', 'Warranty Certificate Issued')
@section('subtitle', 'Your warranty certificate has been successfully issued')

@section('content')
<div class="info-card">
    <h2 class="card-title">
        <i class="fas fa-certificate"></i>
        Warranty Certificate
    </h2>

    <div class="text-center mb-20">
        <h1 style="font-size: 19px; color: #495057;">Your warranty certificate has been issued!</h1>
        <p class="text-justify mt-15">Hello, {{ $warranty->first_name }}! Your warranty certificate has been issued</p>
        <p class="text-justify mt-15">Click the button below or see the email attachments to access your certificate!</p>
    </div>
</div>

<div class="text-center mt-35">
    <a href="{{ asset('storage/'.$warranty->certificate_file) }}" class="btn">
        <i class="fas fa-file-pdf"></i> View Certificate
    </a>
</div>

<div class="text-center mt-35">
    <p style="color: #495057; font-size: 16px;">Thank you for your preference!</p>
</div>
@endsection

@section('footer-text', 'This warranty certificate was issued by PermShield. Keep this document safe for future reference.')
