@extends('template.main-template')

@section('content')
    <section class="custom-hero"></section>
    <div id="content">

        <!--======= CONATACT  =========-->
        <section class="contact padding-top-100 padding-bottom-100">
            <div class="container">
                <div class="contact-form">
                    <h5 class="text-center" style="font-size: 2.3em;">Flooring FAQs</h5>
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

                    <div class="schema-faq-code" itemscope="" itemtype="https://schema.org/FAQPage">
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">Where can I buy Permshield?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">We’re proud of our national network of specialty flooring retailers. <a style="font-weight: 700;" target="_blank" href="{{ route('pages.all', 'where-to-buy') }}">Click here</a> to find a retailer near you.</p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">Can I install my Permshield floor myself?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">Yes. Our planks and tiles allow for “Floating Installation” over many existing floors, and the click installation method is suitable for the average DIY installer. <a style="font-weight: 700;" target="_blank" href="{{ route('pages.all', 'instalation-maintenance') }}">Click here</a> for installation instructions.</p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">What tools do I need to install Permshield floors?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">The necessities are a flooring mallet, tapping block, and a pull bar. We highly recommend using ¼” inch spacers and a crosscut power saw with a blade suitable for plastics. Other basics to have on hand include a pencil, chalk line, tape measure and proper tape. </p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">When the last piece is installed, what’s next?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">First of all, sweep, dust mop or vacuum the floor to remove all loose dirt and grit. Then lightly damp mop with well wrung mop. Always use proper protection and care when moving furniture or other heavy objects across the floor. </p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">How do I clean my Permshield floor?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">Simply sweep or run a dry dust mop over it to get up the dirt, dust and grit. Avoid treated dust mops as they may leave a residue behind which can dull your floor over time. For a more thorough clean, you'll want a ph-neutral cleaner, so nothing with a floor polish or detergent in it. Follow label instructions and always vacuum or dust mop before any type of wet cleaning.</p>
                                <p itemprop="text" class="faq-a">Do not use vacuums with rotating beater bars on hard surfaces. Stay away from steam mops. Avoid using products that contain detergent, wax, citrus or floor polish.</p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">How do I remove spots & spills?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">As with any flooring surface, you’ll want to absorb wet spills as quickly as possible by blotting with paper or cloth towels. Rinse with water if necessary and blot dry. Dried spots should be removed by gentle agitation, then rinsed with water and blotted dry. </p>
                                <p itemprop="text" class="faq-a">For stubborn spots that water or our Permshield cleaner won't remove, use simple rubbing alcohol (isopropyl alcohol) with a clean white cloth. Do not use detergents or abrasive cleaners since these products can leave a dull residue. </p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">What warranties does Permshield offer?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">All Permshield's floors feature a Limited Lifetime Residential warranty. We also feature competitive commercial warranties. <a style="font-weight: 700;" target="_blank" href="{{ route('pages.all', 'warranty-registration') }}">See our warranty for specific details</a>. </p>
                            </div>
                        </div>
                        <div itemscope="" itemprop="mainEntity" itemtype="https://schema.org/Question"
                            class="faq-question">
                            <h3 itemprop="name" class="faq-q">How do I register the warranty for my Permshield floor?</h3>
                            <div itemscope="" itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                <p itemprop="text" class="faq-a">Registering your Permshield floor purchase is easy and only takes a couple of minutes. <a style="font-weight: 700;" target="_blank" href="{{ route('pages.all', 'warranty-registration') }}">Visit our warranty registration page to get started</a>.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection

@push('javascript')
    <script>
        jQuery('.faq-q').click(function() {
            if (jQuery(this).siblings().find('.faq-a').is(':visible')) {
                jQuery(this).removeClass('faq-q-open');
                jQuery(this).siblings().find('.faq-a').removeClass('faq-a-open').slideUp();
            } else {
                jQuery(this).addClass('faq-q-open');
                jQuery(this).siblings().find('.faq-a').addClass('faq-a-open').slideDown();
            }
        })
    </script>
@endpush

@push('css')
    <style>
        .schema-faq-code {
            border: 1px solid #dedee0;
            border-radius: 10px;
            background-color: #fefbf9;
            overflow: hidden;
        }

        .schema-faq-code .faq-q {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            padding: 12px 56px 12px 12px;
            line-height: 1.4;
            cursor: pointer;
            position: relative;
            border-bottom: 1px solid #dedee0;
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -khtml-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .faq-q:after {
            content: "+";
            position: absolute;
            top: 50%;
            right: 0;
            width: 56px;
            text-align: center;
            -webkit-transform: translateY(-50%);
            -moz-transform: translateY(-50%);
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
            font-weight: bold;
            color: #000;
            font-size: 20px;
        }

        .faq-q.faq-q-open:after {
            content: "-";
        }

        .faq-a {
            margin: 0;
            padding: 12px;
            background-color: #fff;
            font-size: 14px;
            line-height: 1.4;
            border-bottom: 1px solid #dedee0;
            display: none;
        }

        .schema-faq-code .faq-question:last-child .faq-a {
            border-bottom: 0px;
        }
    </style>
@endpush
