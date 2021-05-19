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
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}}) bottom" {{--style="background: url(images/background/5.png;) center bottom / cover;"--}}>
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>{{$service->title}}</h1>
                                    <p>{{$service->subtitle}}</p>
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
                <div class="row align-items-center">

                    <div class="col-md-6">
                        {!! $service->description !!}
                    </div>

                    <div class="col-md-6">
                        <img src="{{url('/').$service->image}}" class="img-fluid" alt="">
                    </div>

                </div>

                <div class="spacer-double"></div>

                <div class="row">

                    <div class="col-md-12 text-center">
                        <h3>Benefits of {{$service->title}}</h3>
                    </div>
                    @foreach(json_decode($service->benefits) as $benefit )
                    <div class="col-lg-3 col-md-6">
                        <div class="feature-box-type-2 mb30" data-bgcolor="#B3CAFF">
                            <i class="{{$benefit->icon}}"></i>
                            <h4>{{$benefit->title}}</h4>
                        </div>
                    </div>
                    @endforeach

                    <div class="spacer-double"></div>

                    <div class="col-md-12 text-center">
                        <h3>{{$service->title}} FAQ</h3>
                    </div>

                    <div class="col-md-6">
                        <div id="accordion-1" class="accordion accordion-style-1">
                        @foreach(json_decode($service->faqs) as $faq )
                            @if ($loop->index%2==0)
                                <!-- Accordion item  -->
                                    <div class="card">
                                        <div id="heading-a1" class="card-header bg-white shadow-sm border-0">
                                            <h6 class="mb-0 font-weight-bold">
                                                <a href="#" data-toggle="collapse" data-target="#collapse-a{{$loop->index}}" aria-expanded="false" aria-controls="collapse-a{{$loop->index}}" class="d-block position-relative text-dark collapsible-link py-2">{{$faq->question}}</a></h6>
                                        </div>
                                        <div id="collapse-a{{$loop->index}}" aria-labelledby="heading-a1" data-parent="#accordion-1" class="collapse">
                                            <div class="card-body p-4">
                                                <p class="m-0">{{$faq->answer}}</p>
                                            </div>
                                        </div>
                                    </div>
                            @endif
                        @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Accordion -->
                        <div id="accordion-2" class="accordion accordion-style-1">
                        @foreach(json_decode($service->faqs) as $faq )
                            @if ($loop->index%2!=0)
                                <!-- Accordion item  -->
                                    <div class="card">
                                        <div id="heading-a1" class="card-header bg-white shadow-sm border-0">
                                            <h6 class="mb-0 font-weight-bold">
                                                <a href="#" data-toggle="collapse" data-target="#collapse-a{{$loop->index}}" aria-expanded="false" aria-controls="collapse-a{{$loop->index}}" class="d-block position-relative text-dark collapsible-link py-2">{{$faq->question}}</a></h6>
                                        </div>
                                        <div id="collapse-a{{$loop->index}}" aria-labelledby="heading-a1" data-parent="#accordion-1" class="collapse">
                                            <div class="card-body p-4">
                                                <p class="m-0">{{$faq->answer}}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>



            </div>
        </section>



        <section data-bgimage="url({{asset('theme/images/background/7.png')}} center">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2><span class="id-color">Call us</span> for further information. Bit Dream IT customer care is here to help you <span class="id-color">anytime</span>. </h2>
                        <p class="lead">We're available for 24 hours!</p>
                    </div>

                    <div class="col-md-6 text-lg-center text-sm-center">
                        <div class="phone-num-big">
                            <i class="fa fa-phone id-color"></i>
                            <span class="pnb-text">
									Call Us Now
								</span>
                            <span class="pnb-num">
									{{get_static_option('contact_phone')}}
								</span>
                        </div>
                        <a href="{{route('contact.us')}}" class="btn-custom capsule med">Contact Us</a>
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
