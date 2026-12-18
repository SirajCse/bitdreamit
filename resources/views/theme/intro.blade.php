@extends('theme.layouts.layoutMaster')
{{-- page title --}}
@section('title','Intro')

{{-- vendor styles --}}
@section('vendor-styles')


@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    <div class="no-bottom no-top" id="content">
        <div id="top"></div>

        <section data-bgimage="url({{asset('theme/images/background/1.png')}} bottom" style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;" class="full-height vertical-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 wow fadeInRight" data-wow-delay=".5s">

                        <div class="h1">Available to used <br>your
                            <div class="typed-strings">
                                <p><span class="id-color">Bit</span></p>
                                <p><span class="id-color">Dream</span></p>
                                <p><span class="id-color">IT</span></p>
                            </div>
                            <div class="typed"></div>

                            Products
                        </div>

                        <p class="lead">App Development, Web Development, Hospital Management System, Lab Management System, Recipes Management System, Restaurant Management System, POS System, Shop Management, VPN reseller distribution, quotation, CRM, Business, ERP, School Management, Existing Software update, Web hosting , Accounting software, live chat etc.</p>
                        <div class="spacer-20"></div>
                        {{--<a class="btn-custom" href="#">View Demos</a>&nbsp;
                        <a class="btn-border" href="#">Buy Now</a>--}}
                        <div class="mb-sm-30"></div>
                    </div>

                    <div class="col-lg-6 offset-lg-1 wow fadeInLeft" data-wow-delay=".5s">
                        <img src="{{asset('theme/images/misc/intro.svg')}}" class="img-fluid" alt="" />
                    </div>
                </div>
            </div>
        </section>

        <section class="no-top no-bottom">
            <div class="padding20">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-lg-6 offset-lg-3">
                            <div class="text-center">
                                <h2>Our client's</h2>
                                <div class="spacer-20"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('home')}}">
                                    <img src="{{asset('theme/images-demo/bdit.png')}}" class="img-fluid">
                                    <h4>Default</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="https://www.htncr.org">
                                    <img src="{{asset('theme/images-demo/htncr.png')}}" class="img-fluid">
                                    <h4>HTNCR</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="https://www.ebitdit.com">
                                    <img src="{{asset('theme/images-demo/ebook.png')}}" class="img-fluid">
                                    <h4>Ebook</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="https://www.tyreexpress.ebitdit.com/">
                                    <img src="{{asset('theme/images-demo/tyreexress.png')}}" class="img-fluid">
                                    <h4>Tyre Exress BD</h4>
                                </a>
                            </div>
                        </div>


                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="#">
                                    <img src="{{asset('theme/images-demo/preview-5.jpg')}}" class="img-fluid">
                                    <h4>Apps</h4>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        {{--<section class="no-top no-bottom">
            <div class="padding20">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-lg-6 offset-lg-3">
                            <div class="text-center">
                                <h2>Inner Pages Demo</h2>
                                <div class="spacer-20"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="#">
                                    <img src="{{asset('theme/images-demo/template-1.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('service.icon.boxed')}}">
                                    <img src="{{asset('theme/images-demo/template-2.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('pricing.plans')}}">
                                    <img src="{{asset('theme/images-demo/template-3.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('our.team')}}">
                                    <img src="{{asset('theme/images-demo/template-4.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('our.history')}}">
                                    <img src="{{asset('theme/images-demo/template-5.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="#">
                                    <img src="{{asset('theme/images-demo/template-6.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('service.icon')}}">
                                    <img src="{{asset('theme/images-demo/template-7.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('help.center')}}">
                                    <img src="{{asset('theme/images-demo/template-8.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>


                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('gallery')}}">
                                    <img src="{{asset('theme/images-demo/template-10.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{route('careers')}}">
                                    <img src="{{asset('theme/images-demo/template-11.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="{{'services.image'}}">
                                    <img src="{{asset('theme/images-demo/template-12.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>--}}

    </div>
@endsection

<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script>
        $(function () {
            // jquery typed plugin
            $(".typed").typed({
                stringsElement: $('.typed-strings'),
                typeSpeed: 100,
                backDelay: 1500,
                loop: true,
                contentType: 'html', // or text
                // defaults to false for infinite loop
                loopCount: false,
                callback: function () { null; },
                resetCallback: function () { newTyped(); }
            });
        });
    </script>
@endsection
<!-- END: Page JS-->
