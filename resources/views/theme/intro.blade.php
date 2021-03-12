@extends('theme.layouts.layoutMaster')
{{-- page title --}}
@section('title','Home')

{{-- vendor styles --}}
@section('vendor-styles')


@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    <div class="no-bottom no-top" id="content">
        <div id="top"></div>

        <section data-bgimage="url({{asset('theme/images/background/1.png')}} bottom" class="full-height vertical-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 wow fadeInRight" data-wow-delay=".5s">

                        <div class="h1">Ready to launch<br>your
                            <div class="typed-strings">
                                <p><span class="id-color">Startup</span></p>
                                <p><span class="id-color">Software</span></p>
                                <p><span class="id-color">Agency</span></p>
                            </div>
                            <div class="typed"></div>
                        </div>

                        <p class="lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim.</p>
                        <div class="spacer-20"></div>
                        <a class="btn-custom" href="#">View Demos</a>&nbsp;
                        <a class="btn-border" href="#">Buy Now</a>
                        <div class="mb-sm-30"></div>
                    </div>

                    <div class="col-lg-6 offset-lg-1 wow fadeInLeft" data-wow-delay=".5s">
                        <img src="asset('theme/images/misc/3.png" class="img-fluid" alt="" />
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
                                <h2>Homepage Demo</h2>
                                <div class="spacer-20"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="index.html">
                                    <img src="images-demo/preview-1.jpg')}}" class="img-fluid">
                                    <h4>Default</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="index-startup.html">
                                    <img src="images-demo/preview-2.jpg')}}" class="img-fluid">
                                    <h4>Startup</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="index-coworking.html">
                                    <img src="images-demo/preview-3.jpg')}}" class="img-fluid">
                                    <h4>Co-working</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="index-agency.html">
                                    <img src="images-demo/preview-4.jpg')}}" class="img-fluid">
                                    <h4>Agency</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="index-apps.html">
                                    <img src="images-demo/preview-5.jpg')}}" class="img-fluid">
                                    <h4>Apps</h4>
                                </a>
                            </div>
                        </div>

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
                                <h2>Inner Pages Demo</h2>
                                <div class="spacer-20"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="service-single.html">
                                    <img src="images-demo/template-1.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="services-icon-boxed.html">
                                    <img src="images-demo/template-2.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="pricing-plans.html">
                                    <img src="images-demo/template-3.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="our-team.html">
                                    <img src="images-demo/template-4.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="our-history.html">
                                    <img src="images-demo/template-5.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="icons-font-awesome.html">
                                    <img src="images-demo/template-6.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="services-icon.html">
                                    <img src="images-demo/template-7.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="help-center.html">
                                    <img src="images-demo/template-8.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="login-2.html">
                                    <img src="images-demo/template-9.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="gallery.html">
                                    <img src="images-demo/template-10.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="careers.html">
                                    <img src="images-demo/template-11.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 mb30">
                            <div class="de-box-image">
                                <a href="services-image.html">
                                    <img src="images-demo/template-12.jpg')}}" class="img-fluid">
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection

<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')

@endsection
<!-- END: Page JS-->
