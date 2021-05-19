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
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}} bottom" style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>Our Services</h1>
                                    <p style="display:none">Awsome Page Teaser Here</p>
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

                    @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6 col-sm-6 mb30">
                        <div class="fp-wrap f-invert mb20">
                            <div class="fp-icon"><i class="{{$service->icon}}"></i></div>
                            <img src="{{asset(url('/').$service->image)}}" class="fp-image img-fluid" alt="">
                        </div>

                        <h4>{{$service->title}}</h4>
                        <p>{{$service->excerpt}}</p>
                    </div>
                    @endforeach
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
