@extends('template.main-template')

@section('content')
    <section class="custom-hero"></section>
    <div id="content">

        <!--======= CONATACT  =========-->
        <section class="contact padding-top-100 padding-bottom-100">
            <div class="container">
                <div class="contact-form">
                    <h5>Where To Buy?</h5>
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

                    <div id="map" style="width: 100%; height: 500px;"></div>

                </div>
            </div>
        </section>
    </div>
@endsection

@push('javascript')
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCX96rRmMEdX-nksNASByYHD3mnki7S-cc&callback=initMap" async
        defer></script>
    <script>
        function initMap() {
            const locations = [{
                    lat: -31.56391,
                    lng: 147.154312
                },
                {
                    lat: -33.718234,
                    lng: 150.363181
                },
                {
                    lat: -33.727111,
                    lng: 150.371124
                },
                {
                    lat: -33.848588,
                    lng: 151.209834
                },
                {
                    lat: -33.851702,
                    lng: 151.216968
                },
                {
                    lat: -34.671264,
                    lng: 150.863657
                },
                {
                    lat: -35.304724,
                    lng: 148.662905
                },
                {
                    lat: -36.817685,
                    lng: 175.699196
                },
                {
                    lat: -36.828611,
                    lng: 175.790222
                },
                {
                    lat: -37.75,
                    lng: 145.116667
                },
                {
                    lat: -37.759859,
                    lng: 145.128708
                },
                {
                    lat: -37.765015,
                    lng: 145.133858
                },
                {
                    lat: -37.770104,
                    lng: 145.143299
                },
                {
                    lat: -37.7737,
                    lng: 145.145187
                },
                {
                    lat: -37.774785,
                    lng: 145.137978
                },
                {
                    lat: -37.819616,
                    lng: 144.968119
                },
                {
                    lat: -38.330766,
                    lng: 144.695692
                },
                {
                    lat: -39.927193,
                    lng: 175.053218
                },
                {
                    lat: -41.330162,
                    lng: 174.865694
                },
                {
                    lat: -42.734358,
                    lng: 147.439506
                },
                {
                    lat: -42.734358,
                    lng: 147.501315
                },
                {
                    lat: -42.735258,
                    lng: 147.438
                },
                {
                    lat: -43.999792,
                    lng: 170.463352
                },
            ];

            const map = new google.maps.Map(document.querySelector('#map'), {
                center: {
                    lat: 39.9500263,
                    lng: -106.1913003
                },
                zoom: 4,
            })

            const markers = locations.map((position, i) => {

                const marker = new AdvancedMarkerView({
                    map: map,
                    position: position,
                    title: '231'
                })
            })
        }
    </script>
@endpush

@push('css')
@endpush
