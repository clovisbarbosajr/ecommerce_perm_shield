@extends('template.main-template')

@section('content')
    <section class="custom-hero"></section>
    <div id="content">

        <!--======= CONATACT  =========-->
        <section class="contact padding-top-100 padding-bottom-100">
            <div class="container">
                <div class="contact-form">
                    <h5 class="text-center" style="font-size: 2.3em;">Warranty Registration</h5>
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

                            <!--======= FORM  =========-->
                            <form role="form" id="contact_form" class="contact-form" method="post"
                                action="{{ route('actions.sendWarrantyForm') }}" enctype="multipart/form-data">
                                @csrf
                                <ul class="row">
                                    <li class="col-sm-6">
                                        <label>First Name *
                                            <input type="text" class="form-control" name="first_name" id="name"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Last Name *
                                            <input type="text" class="form-control" name="last_name" id="last_name"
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
                                        <label>ZipCode *
                                            <input type="text" class="form-control" name="zipcode" id="zipcode"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Address Line 1 *
                                            <input type="text" class="form-control" name="address_line_1"
                                                id="address_line_1" placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Address Line 2
                                            <input type="text" class="form-control" name="address_line_2"
                                                id="address_line_2" placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>City
                                            <input type="text" class="form-control" name="city" id="city"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>State
                                            <input type="text" class="form-control" name="state" id="state"
                                                placeholder="">
                                        </label>
                                    </li>


                                    <li class="col-sm-12">
                                        <h5 class="margin-top-25">Purchase Information:</h5>
                                    </li>

                                    <li class="col-sm-12">
                                        <label>Where did you purchase your product? *
                                            <input type="text" class="form-control" name="store_name" id="store_name"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Date
                                            <input type="date" class="form-control" name="date" id="date"
                                                placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-6">
                                        <label>Product *

                                            {{-- <input type="text" class="form-control" name="product_name" id="product_name"
                                                placeholder=""> --}}
                                        </label>
                                        <select class="form-control" name="product_id" id="product_id">
                                            <option  value="">Select a Product</option>

                                            @foreach ($products as $product)

                                                <option value="{{$product->id}}">{{ $product->product_title }}</option>

                                            @endforeach

                                        </select>
                                    </li>
                                    <li class="col-sm-12">
                                        <label>Upload Your Invoice *
                                            <input type="file" class="form-control" name="invoice_field" id="invoice_field"
                                                placeholder="">
                                        </label>
                                    </li>

                                    <li class="col-sm-6">
                                        <label>Quantity
                                            <input type="number" step="1" min="1" class="form-control"
                                                name="quantity" value="1" id="quantity" placeholder="">
                                        </label>
                                    </li>
                                    <li class="col-sm-7">
                                        <div id="recaptchaContainer"></div>
                                        <div class="g-recaptcha" data-sitekey="{{ env('WEBSITE_KEY', '6LfrNbYpAAAAAPSEpbplq2RIwZUmIMmRmtX0ndJ8') }}"></div>
                                    </li>


                                    <li class="col-sm-12">
                                        <button type="submit" value="submit" class="btn" id="btn_submit"
                                            onClick="proceed();">Register Product</button>
                                    </li>
                                </ul>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('javascript')
    <script async src="https://www.google.com/recaptcha/api.js"></script>
    {{-- <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit"
    async defer>
</script> --}}
@endpush

@push('css')
    <link rel="preconnect" href="https://www.google.com">
    <link rel="preconnect" href="https://www.gstatic.com" crossorigin>
@endpush
