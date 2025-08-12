@extends('template.main-template')

@section('content')
    <section class="custom-hero"></section>
    <div id="content">

        <!--======= CONATACT  =========-->
        <section class="contact padding-top-100 padding-bottom-100">
            <div class="container">
                <div class="contact-form">
                    <h5 class="text-center" style="font-size: 2.3em;">Message us</h5>
                    <div class="row">
                        <div class="col-md-8">

                            <!--======= Success Msg =========-->
                            @if (session('success'))
                            <div id="" class="success-msg"> <i class="fa fa-paper-plane-o"></i>
                                {{session()->get('success')}}
                            </div>
                            @endif

                            <!--======= Error Msg =========-->
                            @if ($errors->any())
                                <div id="" class="error-msg">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!--======= FORM  =========-->
                            <form role="form" id="contact_form" class="contact-form" method="post"
                                action="{{ route('actions.sendContactForm') }}">
                                @csrf
                                <ul class="row">
                                    <li class="col-sm-6">
                                        <label>full name *
                                            <input type="text" class="form-control" name="name" id="name"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Email *
                                            <input type="text" class="form-control" name="email" id="email"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Phone *
                                            <input type="text" class="form-control" name="phone" id="company"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>SUBJECT
                                            <input type="text" class="form-control" name="subject" id="website"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-12">
                                        <label>Message
                                            <textarea class="form-control" name="msg" id="message" rows="5" placeholder=""></textarea>
                                        </label>
                                    </li>
                                    <!-- Campo honeypot para bloquear bots (deve permanecer vazio) -->
                                    <li class="col-sm-12 honeypot-field" style="display:none;">
                                        <label>Website
                                            <input type="text" name="website" tabindex="-1" autocomplete="off" />
                                        </label>
                                    </li>
                                    <!-- fim honeypot -->
                                    <li class="col-sm-12">
                                        {{-- <div id="recaptchaContainer"></div> --}}
                                        <div class="g-recaptcha" data-sitekey="{{ env('WEBSITE_KEY', '6LcRWLgpAAAAAASQv_KLrARI1KKZIR-fvdSYVP8B') }}" data-callback="onRecaptchaSuccess" data-expired-callback="onRecaptchaExpired"></div>
                                        <div id="recaptcha-error" class="error-message" style="display: none; color: #dc3545; margin-top: 5px; font-size: 14px;">
                                            Please complete the reCAPTCHA verification
                                        </div>
                                    </li>
                                    <li class="col-sm-12">
                                        <button type="submit" value="submit" class="btn" id="btn_submit">SEND</button>
                                        {{-- <button type="submit" value="preview" class="btn btn-secondary"
                                            style="margin-left: 10px; background-color: #6c757d;"
                                            formaction="{{ route('actions.sendContactForm') }}?preview=true">PREVIEW EMAIL</button> --}}
                                    </li>
                                </ul>
                            </form>
                        </div>

                        <!--======= ADDRESS INFO  =========-->
                        <div class="col-md-4">
                            <div class="contact-info">
                                <h6>OUR ADDRESS</h6>
                                <ul>
                                    <li> <i class="icon-map-pin"></i> 1800 N Powerline Rd #5, Pompano Beach, FL 33069</li>
                                    <li> <i class="icon-call-end"></i> 954.586.4535</li>
                                    <li> <i class="icon-envelope"></i> <a href="mailto:info@permshield.com"
                                            target="_top">info@permshield.com</a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('javascript')
<script defer src="https://code.getmdl.io/1.3.0/material.min.js"></script>
<script defer src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
// Função para validar o reCAPTCHA
function validateRecaptcha() {
    // Verificar se o grecaptcha está disponível
    if (typeof grecaptcha === 'undefined') {
        console.error('reCAPTCHA não está carregado');
        return false;
    }

    const recaptchaResponse = grecaptcha.getResponse();

    if (!recaptchaResponse || recaptchaResponse.length === 0) {
        document.getElementById('recaptcha-error').style.display = 'block';
        return false;
    }

    document.getElementById('recaptcha-error').style.display = 'none';
    return true;
}

// Função para validar o formulário antes do envio
function validateContactForm() {
    if (!validateRecaptcha()) {
        // Scroll para o reCAPTCHA se houver erro
        document.querySelector('.g-recaptcha').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        return false;
    }

    return true;
}

// Adicionar validação no envio do formulário
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact_form');

    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateContactForm()) {
                e.preventDefault();
                return false;
            }
        });
    }
});

// Callback quando o reCAPTCHA é completado
function onRecaptchaSuccess() {
    const errorElement = document.getElementById('recaptcha-error');
    if (errorElement) {
        errorElement.style.display = 'none';
    }
}

// Callback quando o reCAPTCHA expira
function onRecaptchaExpired() {
    const errorElement = document.getElementById('recaptcha-error');
    if (errorElement) {
        errorElement.style.display = 'block';
        errorElement.textContent = 'reCAPTCHA expired. Please complete it again.';
    }
}
</script>
@endpush

@push('css')
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://code.getmdl.io/1.3.0/material.indigo-pink.min.css">

<style>
.error-message {
    color: #dc3545;
    margin-top: 5px;
    font-size: 14px;
    font-weight: 500;
}

.g-recaptcha {
    margin-bottom: 10px;
}

.error-msg {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 14px;
}

.error-msg i {
    margin-right: 8px;
    color: #dc3545;
}

.error-msg ul {
    margin: 10px 0 0 0;
    padding-left: 20px;
}

.error-msg li {
    margin-bottom: 5px;
}

.success-msg {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
}

.success-msg i {
    margin-right: 8px;
    color: #28a745;
}
</style>
@endpush

