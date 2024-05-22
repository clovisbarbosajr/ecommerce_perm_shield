@extends('template.main-template')

@section('content')
    <section class="sub-bnr"
        style="background: url({{ asset('template/images/banners/cart-hero.png') }}); background-position: center !important; max-height: 120px!important;"
        data-stellar-background-ratio="0.5">
        <div class="position-center-center">
            <div class="container">
                <h4>Change Your Password</h4>
            </div>
        </div>
    </section>

    <section class="chart-page padding-top-50 padding-bottom-100">
        <div class="container">

            <!-- Payments Steps -->
            <div class="shopping-cart">

                <!-- SHOPPING INFORMATION -->
                <div class="cart-ship-info">


                    @if ($errors->any())
                        <div class="row">
                            <div class="alert alert-danger padding-left-50">
                                @foreach ($errors->all() as $error)
                                    <p><b>{{ $error }}</b></p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="row">

                        <!-- ESTIMATE SHIPPING & TAX -->
                        <div class="col-lg-12">
                            <form method="POST" action={{ route('password.reset.action') }}>
                                @csrf
                                <input type="hidden" name="token" value="{{$token}}" autocomplete="false">
                                <ul class="row">

                                    <!-- Name -->
                                    <li class="col-md-12">
                                        <label> E-Mail
                                            <input type="text" name="email" value="" id="email_forgot" placeholder="" >
                                        </label>
                                    </li>
                                    <li class="col-md-12">
                                        <label> New Password
                                            <input type="password" name="password" value="" id="email_forgot" placeholder="" >
                                        </label>
                                    </li>
                                    <li class="col-md-12">
                                        <label> Password Confirmation
                                            <input type="password" name="password_confirmation" value="" id="email_forgot" placeholder="" >
                                        </label>
                                    </li>

                                    <!-- LOGIN -->
                                    <div class="row">
                                        <button class="btn btn-block" type="submit">Reset Password</button>
                                    </div>
                                </ul>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('javascript')
    <script>
        async function handleChangePassword() {
            // Enviar requisição para alterar senha
            let email = document.querySelector('#email_forgot').value

            if (email.length > 0) {

                let req = await fetch("{{route('customer.recovery')}}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        email
                    })
                });
                document.querySelector('#text-send').innerHTML = 'An email with instructions to change your password has been sent!'

            }


            return false;
        }
    </script>


@endpush
