@extends('template.main-template')

@section('content')
    <section class="custom-hero"></section>
    <div id="content">

        <!--======= CONATACT  =========-->
        <section class="padding-top-100 padding-bottom-50">
            <div class="container">
                <div class="contact-form">
                    <h5 class="text-center" style="font-size: 2.3em;">Digital Catalog</h5>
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
                <iframe onload="onLoadIframe()" src="https://heyzine.com/flip-book/c09bab9862.html#page/1" frameborder="0"
                    style="width: 100%; height: 70vh;"></iframe>
            </div>
        </section>


    </div>
@endsection

@push('javascript')
    {{-- <script src="{{ asset('pdf-flip/js/jquery.min.js') }}"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://3dflipbook.net/js/html2canvas.min.js"></script>
    <script src="https://3dflipbook.net/js/three.min.js"></script>
    <script src="https://3dflipbook.net/js/pdf.min.js"></script>

    <script src="https://3dflipbook.net/js/3dflipbook.min.js"></script>

    <!-- To create 3D FlipBook from PDF -->
    <script type="text/javascript">
        function onLoadIframe() {
            let iframe = document.querySelector('iframe')

            
        }
    </script>
@endpush

@push('css')
    <style>
        .logo-backs2 {
            display: none;
        }
    </style>
@endpush
