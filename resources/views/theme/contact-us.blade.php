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
                                    <h1>Contact Us</h1>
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


        <section class="no-top" data-bgimage="url({{asset('theme/images/background/3.png')}} top">
            <div class="container">
                <div class="row">

                    <div class="col-lg-8 offset-md-2 mb-sm-30">
                        <h3>Do you have any question?</h3>

                        <form  action="{{route('contact.send')}}" method="POST" class="form-border"  >
                            @csrf
                            <div class="field-set">
                                <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" />
                            </div>

                            <div class="field-set">
                                <input type="text" name="email" id="email" class="form-control" placeholder="Your Email" />
                            </div>

                            <div class="field-set">
                                <input type="text" name="subject" id="subject" class="form-control" placeholder="Your Subject" />
                            </div>

                            <div class="field-set">
                                <textarea name="message" id="message" class="form-control" placeholder="Your Message"></textarea>
                            </div>

                            <div class="spacer-half"></div>

                            <div id="submit">
                                <button type="submit" class="btn btn-primary btn btn-custom text-center mt-1">{{__('Save')}}</button>
                            </div>
                            @if (\Session::has('success'))
                                <div class="alert success alert-success">
                                       {!! \Session::get('success') !!}
                                </div>
                            @endif

                            @if (\Session::has('fail'))
                                <div class="alert success alert-danger">
                                    {!! \Session::get('fail') !!}
                                </div>
                            @endif

                        </form>
                    </div>

                    <div class="spacer-double"></div>

                    <div class="col-lg-8 offset-md-2 mb30">
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <div class="padding40 bg-color-2 text-light box-rounded">
                                    <h3>Office</h3>
                                    <address class="s1">
                                        <span><i class="fa fa-map-marker fa-lg"></i>{{get_static_option('contact_address')}}</span>
                                        <span><i class="fa fa-phone fa-lg"></i>{{get_static_option('contact_phone')}}</span>
                                        <span><i class="fa fa-envelope-o fa-lg"></i><a href="mailto:{{get_static_option('contact_email')}}">
                                                {{get_static_option('contact_email')}}</a></span>
                                        <span><i class="fa fa-file-pdf-o fa-lg"></i><a href="#">Download Brochure</a></span>
                                    </address>
                                </div>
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
