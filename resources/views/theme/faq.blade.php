@extends('theme.layouts.layoutMaster')
{{-- page title --}}
@section('title','FAQs')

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
                                    <h1>{{$data_faqs->title}}</h1>
                                    <p>{{$data_faqs->description}}</p>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->


        <!-- section begin -->
        <section class="no-top relative pos-top">
            <div class="container">
                <div class="row">

                    <div class="col-md-6">
                        <!-- Accordion -->
                        <div id="accordion-1" class="accordion accordion-style-1">

                            <!-- Accordion item -->

                            @foreach ($data_faqs->faqs as $faq)
                                @if($loop->even)
                                    <div class="card">

                                        <div id="heading-a{{$loop->index}}" class="card-header bg-white shadow-sm border-0">
                                            <h6 class="mb-0 font-weight-bold">
                                                <a href="#" data-toggle="collapse" data-target="#collapse-a{{$loop->index}}" aria-expanded="false" aria-controls="collapse-a{{$loop->index}}" class="d-block position-relative text-dark collapsible-link py-2">{{$faq->question}}</a></h6>
                                        </div>
                                        <div id="collapse-a{{$loop->index}}" aria-labelledby="heading-a{{$loop->index}}" data-parent="#accordion-1" class="collapse">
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
                            <!-- Accordion item -->
                            @foreach ($data_faqs->faqs as $faq)
                                @if($loop->odd)
                                    <div class="card">
                                        <div id="heading-b{{$loop->index}}" class="card-header bg-white shadow-sm border-0">
                                            <h6 class="mb-0 font-weight-bold"><a href="#" data-toggle="collapse" data-target="#collapse-b{{$loop->index}}" aria-expanded="false" aria-controls="collapse-b{{$loop->index}}" class="d-block position-relative text-dark collapsible-link py-2">{{$faq->question}}</a></h6>
                                        </div>
                                        <div id="collapse-b{{$loop->index}}" aria-labelledby="heading-b{{$loop->index}}" data-parent="#accordion-2" class="collapse">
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
    </div>
    </section>
    <!-- section close -->

    <section data-bgimage="url('theme/images/background/7.png') center">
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
                        <span class="pnb-num">{{get_static_option('contact_phone')}}</span>
                    </div>
                    <a href="{{route('contact.us')}}" class="btn-custom capsule med">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <section id="section-fun-facts" class="pt60 pb60 text-light bg-color-3">
        <div class="container">
            <div class="row box">
                @foreach ($counter_data as $counter)
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="{{($loop->index)*.25}}s">
                        <div class="de_count">
                            <h3 class="timer" data-to="15425" data-speed="3000">{{$counter->value}}</h3>
                            <span>{{$counter->title}}</span>
                        </div>
                    </div>
                @endforeach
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
