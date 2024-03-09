@extends('template.main-template')

@section('content')
    <section class="custom-hero"></section>
    <div id="content">

        <!--======= CONATACT  =========-->
        <section class="padding-top-100 padding-bottom-50">
            <div class="container">
                <div class="contact-form">
                    <h5>Instalation & Maintenance</h5>
                    <div class="row">
                        <div class="col-md-12">

                            <!--======= Success Msg =========-->
                            @if (session('success'))
                                <div id="" class="success-msg">
                                    <i class="fa fa-paper-plane-o"></i>
                                    {{ session()->get('success') }}
                                </div>
                            @endif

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
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div style="position:relative;padding-top:max(60%,324px);width:100%;height:0;">
                    <iframe style="position:absolute;border:none;width:100%;height:100%;left:0;top:0;"
                        src="https://online.fliphtml5.com/zgvvi/mzzs/" seamless="seamless" scrolling="no" frameborder="0"
                        allowtransparency="true" allowfullscreen="true">
                    </iframe>
                </div>
            </div>
        </section>


    </div>
@endsection

@push('javascript')
@endpush

@push('css')
@endpush
