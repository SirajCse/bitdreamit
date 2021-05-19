@extends('theme.layouts.layoutMaster')
{{-- page title --}}
@section('title','About Us')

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
                                <div class="col text-center">
                                    <div class="spacer-single"></div>
                                    <h1>{{$header->title}}</h1>
                                    <p>{{$header->subtitle}}</p>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->


        <section class="no-top" data-bgimage="url({{asset('theme/images/background/6.png')}} center">
            <div class="container">
                @if (1)
                    <div class="row align-items-center">
                        <div class="col-md-5 ">
                            <img src="{{asset(url('/').$header->image)}}" class="img-fluid" alt="">
                        </div>
                        <div class="col-md-6 offset-md-1">
                            {!! $header->description !!}
                        </div>
                    </div>
                    <div class="spacer-double"></div>
                @endif

                @if (1)
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3>Team Of Bit Dream IT</h3>
                        </div>
                        @foreach ($teams as $member)
                            <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                                <div class="f-profile text-center">
                                    <div class="fp-wrap f-invert">
                                        <div class="fpw-overlay">
                                            <div class="fpwo-wrap">
                                                <div class="fpwow-icons">
                                                    <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                                    <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                                    <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                                    <a href="#"><i class="fa fa-google-plus fa-lg"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="fpw-overlay-btm"></div>
                                        <img src="{{asset(url('/').$member->profile_image)}}" class="fp-image img-fluid w-100 h-100" alt="">
                                    </div>

                                    <h4>{{$member->name}}</h4>
                                    {{$member->designation}}<br>
                                    @foreach(explode(',',$member->area_of_expertise) as $expert)
                                        <span class="badge badge-secondary">
                                    {{ucwords($expert)}}
                                </span>
                                    @endforeach
                                    {{--<span class="badge badge-light-success">{{$member->area_of_expertise}}</span>--}}
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <div class="spacer-double"></div>
                @endif
                @if (1)
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            {!! $footer->description !!}
                        </div>

                        <div class="col-md-5  offset-md-1">
                            <img src="{{asset(url('/').$footer->image)}}" class="img-fluid" alt="">
                        </div>
                    </div>
                    <div class="spacer-double"></div>
                @endif


                @if (1)
                    <div class="padding40 round" data-bgcolor="#f5f5f5">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <h4 class="no-bottom">Our Clients</h4>
                            </div>
                            <div class="col-md-10">
                                <div id="owl-logo" class="logo-carousel owl-carousel owl-theme">
                                    @foreach(explode(',',$client->image) as $image)
                                        @if (strlen($image)>10)
                                            <img src="{{url('/').$image}}" class="img-fluid" alt=""/>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </section>

            @if (1)
                <section class="pt60 pb60 bg-color-2 text-light">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-8 mb-sm-30 text-lg-left text-sm-center">
                                <h3 class="no-bottom">Awesomeness begin here. Are you ready?</h3>
                            </div>

                            <div class="col-md-4 text-lg-right text-sm-center">
                                <a href="{{route('news')}}" class="btn-custom capsule med">Let's do it!</a>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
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
