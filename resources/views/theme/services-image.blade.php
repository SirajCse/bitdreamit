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

        <!-- section begin -->
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}} bottom">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>Our Services</h1>
                                    <p>Awsome Page Teaser Here</p>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->

        <section class="no-top">
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="fa fa-desktop"></i></div>
                            <img src="{{asset('theme/images/services/1.jpg')}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>Website Design</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="fa fa-paper-plane-o"></i></div>
                            <img src="{{asset('theme/images/services/2.jpg')}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>Email Marketing</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="fa fa-line-chart"></i></div>
                            <img src="{{asset('theme/images/services/3.jpg')}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>Digital Analysis</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="fa fa-object-group"></i></div>
                            <img src="{{asset('theme/images/services/4.jpg')}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>Visual Editor</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="fa fa-hdd-o"></i></div>
                            <img src="{{asset('theme/images/services/5.jpg')}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>Backup &amp; Security</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="fa fa-comments-o"></i></div>
                            <img src="{{asset('theme/images/services/6.jpg')}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>IT Consultancy</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                    </div>

                </div>
            </div>
        </section>

        <section id="section-fun-facts" class="pt40 pb40 text-light bg-color-3">
            <div class="container">

                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="de_count">
                            <h3 class="timer" data-to="15425" data-speed="3000">0</h3>
                            <span>Website Powered</span>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="de_count">
                            <h3 class="timer" data-to="8745" data-speed="3000">0</h3>
                            <span>Clients Supported</span>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6" data-wow-delay=".5s">
                        <div class="de_count">
                            <h3 class="timer" data-to="235" data-speed="3000">0</h3>
                            <span>Awards Winning</span>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="de_count">
                            <h3 class="timer" data-to="15" data-speed="3000">0</h3>
                            <span>Years Experience</span>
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
