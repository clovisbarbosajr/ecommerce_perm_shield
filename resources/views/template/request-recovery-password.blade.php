@extends('template.main-template')

@section('content')
    <section class="sub-bnr"
        style="background: url({{ asset('template/images/banners/cart-hero.png') }}); background-position: center !important; max-height: 120px!important;"
        data-stellar-background-ratio="0.5">
        <div class="position-center-center">
            <div class="container">
                <h4>Recovery Password</h4>
            </div>
        </div>
    </section>

    <section class="chart-page padding-top-50 padding-bottom-100">
        <div class="container">

            <!-- Payments Steps -->
            <div class="shopping-cart">

                <!-- SHOPPING INFORMATION -->
                <div class="cart-ship-info">

                    <div id="notifications"></div>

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
                            <h6>Enter your email</h6>
                            <form method="POST" action={{ route('customer.login.action') }}>
                                @csrf
                                <ul class="row">

                                    <!-- Name -->
                                    <li class="col-md-12">
                                        <label> E-Mail
                                            <input type="text" name="email" value="" id="email_forgot" placeholder="" >
                                        </label>
                                    </li>
                                    <li id="text-send" class="col-12 text-success"></li>
                                    <!-- LOGIN -->
                                    <li class="col-md-8">
                                        <button onClick="handleChangePassword(); return false;" class="btn">Send  reset email</button>
                                    </li>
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
                document.querySelector('#notifications').innerHTML = '<div class="alert alert-success">An email with instructions to change your password has been sent!</div>'

            }


            return false;
        }
    </script>


@endpush
