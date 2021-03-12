@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Home')

{{-- vendor styles --}}
@section('vendor-styles')

@endsection

{{-- page styles --}}
@section('page-styles')
    <style type="text/css">
        .quickLinks-wrap {
            align-items: center;
        }
    </style>
@endsection

@section('content')


    <!--section slider-->
    <div class="section mt-0">

        <!-- BEGIN: Header-->
        <!-- END: Header-->
        <div id="mainSliderWrapper">
            <!--quick links-->
        @include('frontend.header.quick-link')
        <!--//quick links-->
            <div class="loading-content">
                <div class="inner-circles-loader"></div>
            </div>
            <div class="main-slider mb-0 arrows-white arrows-bottom" id="mainSlider"
                 data-slick='{"arrows": false, "dots": true}'>
                @foreach($all_header_slider as $data)
                    <div class="slide">
                        <div class="img--holder"
                             data-bg="{{ render_image_url_by_attachment_id($data->image) }}"></div>
                        <div class="slide-content center">
                            <div class="vert-wrap container">
                                <div class="vert">
                                    <div class="container">
                                        <div class="slide-txt1" data-animation="slideInLeft" data-animation-delay="1s">
                                            {{$data->title}}
                                            <br><b>{{$data->subtitle}}</b></div>
                                        <div class="slide-txt2" data-animation="fadeInUp" data-animation-delay="1.5s">
                                            {{$data->description}}
                                        </div>
                                        <div class="slide-btn">
                                            <a href="{{$data->btn_01_url}}" class="btn btn-white" data-animation="pulse"
                                               data-animation-delay="2s">
                                                <i class="icon-right-arrow"></i>
                                                <span>{{$data->btn_01_text}}</span>
                                                <i class="icon-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!--//section slider-->

    <!--section under slider-->
    <div class="section mt-0 shadow-bot pt-2 pb-0 py-sm-4 mb-2">
        <div class="container">
            <div class="row js-icn-text-alt-carousel">
                @foreach($all_key_features as $key_data)
                    <div class="col-md-6 col-lg-3">
                        <div class="icn-text-alt">
                            <div class="icn-text-alt-icn"><i class="{{$key_data->icon}}"></i></div>
                            <div>
                                <h4 class="icn-text-alt-title">{{$key_data->title}}</h4>
                                <p>{{$key_data->description}}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!--//section under slider-->

    <!--section welcome-->
    <div class="section">
        <div class="container pt-lg-2">
            <div class="title-wrap text-center text-md-left d-lg-none mb-lg-2">
                <div class="h-sub">{{get_static_option('homepage_about_sub_title')}}</div>
                <h2 class="h1">{{get_static_option('homepage_about_title')}}</span></h2>
            </div>
            <div class="row mt-2 mt-md-3 mt-lg-0">
                <div class="col-md-6">
                    <div class="title-wrap hidden d-none d-lg-block text-center text-md-left">
                        <div class="h-sub">{{get_static_option('homepage_about_sub_title')}}</div>
                        <h2 class="h1">Welcome to <span class="theme-color pb-1"><br>
                                    {{get_static_option('homepage_about_title')}}
                                    </span></h2>
                    </div>
                    <div>
                        {!! get_static_option('homepage_about_description') !!}
                    </div>
                    <div class="mt-2 mt-md-4"></div>
                    <a href="#" class="btn-link" data-toggle="modal" data-target="#modalBookingForm">Booking a visit<i
                            class="icon-right-arrow"></i></a>
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <div class="video-wrap embed-responsive embed-responsive-16by9">
                        {!! get_static_option('homepage_about_video_url') !!}
                        {{--<iframe
                            src="https://www.youtube.com/embed/Xro0aXeyJrk?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0&amp;start=70"
                            allowfullscreen>
                        </iframe>--}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//section welcome-->

    <!--section departments-->
    <div class="section" id="departmentsSection">
        <div class="container">
            <div class="title-wrap text-center">
                <h2 class="h1">Our Departments</h2>
                <div class="h-decor"></div>
            </div>
            <p class="text-center max-500">MedEra Medical Center specializes in different medical services for the convenience of community:</p>
            <div class="row mt-lg-4">
                <div class="col-lg-8 col-xl-9">
                    <div class="department-tabs js-department-tabs d-none d-sm-flex">
                        <div class="department-tab active">
                            <div class="department-tab-icon"><i class="icon-brain"></i></div>
                            <div class="department-tab-text">Psychiatry</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-lab"></i></div>
                            <div class="department-tab-text">Laboratory</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-dental"></i></div>
                            <div class="department-tab-text">Dental Medicine</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-cardiology"></i></div>
                            <div class="department-tab-text">Cardiology</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-gynecology"></i></div>
                            <div class="department-tab-text">Gynecology</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-medicine"></i></div>
                            <div class="department-tab-text">Medicine</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-traumatology"></i></div>
                            <div class="department-tab-text">Traumatology</div>
                        </div>
                        <div class="department-tab">
                            <div class="department-tab-icon"><i class="icon-pediatrics"></i></div>
                            <div class="department-tab-text">Pediatrics</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-xl-3">
                    <div class="department-carousel js-department-carousel">
                        <div class="department-item">
                            <h3 data-title="Psychiatry"><span>Psychiatry</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-brain"></i></div>
                                <div class="department-tab-text">Psychiatry</div>
                            </div>
                            <p>We provide a comprehensive continuum of mental health and substance abuse services that include both inpatient an ambulatory services with varying levels of intensity.</p>
                            <p>The treatment programs are designed to meet the needs of dual diagnosis.</p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Laboratory"><span>Laboratory</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-lab"></i></div>
                                <div class="department-tab-text">Laboratory</div>
                            </div>
                            <p>The laboratory has a superior record of high quality performance and is dedicated to provide accurate, timely and cost effective service to our clinicians, their patients and community at large. </p>
                            <p>Our Laboratory operates 24 hours a day, seven days a week, providing excellent turn-around times. </p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Dental Medicine"><span>Dental Medicine</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-dental"></i></div>
                                <div class="department-tab-text">Dental Medicine</div>
                            </div>
                            <p>The Department of Dental Medicine offers comprehensive dental, oral surgery and oral health services in the state of the art, modern facility. </p>
                            <p>Children and adults are cared for by general and pediatric dentist and Board Certified specialists from the more complex procedures. </p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Cardiology"><span>Cardiology</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-cardiology"></i></div>
                                <div class="department-tab-text">Cardiology</div>
                            </div>
                            <p>The Cardiology Department performs all non-invasive cardiac diagnostic procedures.</p>
                            <p>The biggest area of heart disease treated is coronary artery disease e.g. angina. Also treated are abnormal heart rhythms, heart failure, high blood pressure and some rarer conditions.</p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Gynecology"><span>Gynecology</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-gynecology"></i></div>
                                <div class="department-tab-text">Gynecology</div>
                            </div>
                            <p>The Department of Gynecology provides a comprehensive array of services from adolescence through, and beyond menopause. </p>
                            <p>Surgical procedures for emergency and other gynecological conditions are being provided by experienced physicians committed to the welfare of the female population.</p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Medicine"><span>Medicine</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-medicine"></i></div>
                                <div class="department-tab-text">Medicine</div>
                            </div>
                            <p>The Department has a large Internal Medicine residency program and sub-specialty whose Residents and Fellows under the close supervision of our skilled Attending Physicians work together to provide comprehensive, up to date, and effective patient care based on the physicians' extensive medical knowledge and clinical experience.</p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Traumatology"><span>Traumatology</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-traumatology"></i></div>
                                <div class="department-tab-text">Traumatology</div>
                            </div>
                            <p>Our department deals with initial treatment as well as further surgical treatment of accident victims and polytrauma patients. Every member of the team contributes to the continuum of quality trauma care.</p>
                            <p>In addition to treating adults, we provide complex service in the treatment of pediatric patients.</p>
                        </div>
                        <div class="department-item">
                            <h3 data-title="Pediatrics"><span>Pediatrics</span></h3>
                            <div class="department-tab">
                                <div class="department-tab-icon"><i class="icon-pediatrics"></i></div>
                                <div class="department-tab-text">Pediatrics</div>
                            </div>
                            <p>In addition to treating adults, we provide complex service in the treatment of pediatric patients.</p>
                            <p>Our department deals with initial treatment as well as further surgical treatment of accident victims and polytrauma patients. Every member of the team contributes to the continuum of quality trauma care.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//section  departments-->
    <!--section-->
    {{--//ok htncr--}}
    <div class="section">
        <div class="container">
            <div class="title-wrap text-center">
                <h2 class="h1">{{get_static_option('mvs_header_title')}}</h2>
                <div class="h-decor"></div>
            </div>
            <p class="max-900 text-center">{{get_static_option('mvs_header_short_description')}}</p>
            <div class="row js-icn-carousel icn-carousel flex-column flex-sm-row text-center text-sm-left"
                 data-slick='{"slidesToShow": 3, "responsive":[{"breakpoint": 1024,"settings":{"slidesToShow": 2}}]}'>
                <div class="col-md">
                    <div class="icn-text">
                        <div class="icn-text-circle"><i class="{{get_static_option('mission_icon')}}"></i></div>
                        <div>
                            <h5 class="icn-text-title">{{get_static_option('mission_title')}}</h5>
                            <p>{{get_static_option('mission_short_description')}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="icn-text">
                        <div class="icn-text-circle"><i class="{{get_static_option('vision_icon')}}"></i></div>
                        <div>
                            <h5 class="icn-text-title">{{get_static_option('vision_title')}}</h5>
                            <p>{{get_static_option('vision_short_description')}} </p>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="icn-text">
                        <div class="icn-text-circle"><i class="{{get_static_option('principle_icon')}}"></i></div>
                        <div>
                            <h5 class="icn-text-title">{{get_static_option('principle_title')}}</h5>
                            <p>{{get_static_option('principle_short_description')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//section-->

    <!--section services tabs-->
    <div class="section bg-grey py-0">
        <div class="container-fluid px-0">
            <div class="row no-gutters flex-wrap flex-md-nowrap">
                <div class="col-md col-lg-6">
                    <div class="services-tab-wrap float-right">
                        <div class="service-tab-banner d-sm-none mb-3">
                            <img src="{{asset('frontend/images/content/banner-right.jpg')}}" alt="">
                        </div>
                        <h2 class="h1">Additional Services</h2>
                        <div class="d-flex flex-column flex-md-row position-relative mt-1 mt-md-3">
                            <div class="nav nav-pills mt-2 mt-md-0" role="tablist">
                                @foreach ($additional_services as $key =>$value)
                                    <a class="nav-link {{($loop->first)?'active':''}}" data-toggle="pill"
                                       href="#tab-{{str_replace(' ', '_', $key)}}" role="tab">{{$key}}</a>
                                @endforeach
                            </div>
                        </div>
                        <div id="tab-content" class="tab-content mt-1">
                            @foreach ($additional_services as $key =>$value)
                                <div id="tab-{{str_replace(' ', '_', $key)}}"
                                     class="tab-pane fade {{( $loop->first)?' show active ':''}}" role="tabpanel">
                                    <p>{{isset($value[0]->category->description)?$value[0]->category->description:''}}</p>
                                    <div class="row">
                                        <div class="col-sm">
                                            <ul class="marker-list-md-line">
                                                @foreach ($value as $k =>$v)
                                                    @if ($k%2==0)
                                                        <li>{{$v->title}}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="col-sm d-none d-sm-block">
                                            <ul class="marker-list-md-line">
                                                @foreach ($value as $k =>$v)
                                                    @if ($k%2==1)
                                                        <li>{{$v->title}}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                <div class="col-md-auto col-lg-6 service-tab-banner d-none d-sm-block">
                    <img src="{{asset('frontend/images/content/banner-right.jpg')}}" alt="">
                </div>
            </div>
        </div>
    </div>
    <!--//section services tabs-->

    <!--section single service -->
    <div class="section">
        <div class="container">
            <div class="title-wrap text-center">
                <h2 class="h1">What We Also Do</h2>
                <div class="h-decor"></div>
            </div>
            <div class="single-service-carousel js-single-service-carousel">
                @php
                    $i=0;
                @endphp
                @foreach ($feature_service as $item)
                    @php
                        $i++;
                    @endphp
                    @if ($i%2 == 0)
                        <div class="single-service">
                            <div class="row">
                                <div class="col-md">
                                    <div class="text-right pl-0 pl-md-3 pl-lg-6">
                                        <h3>{{$item->title}}</h3>
                                        <p> {{$item->excerpt}} </p>
                                        <div class="btn-wrap">
                                            <a href="#" class="btn btn-hover-fill">
                                                <i class="icon-right-arrow"></i>
                                                <span>Read more</span>
                                                <i class="icon-right-arrow"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md col-img">
                                    <img src="{{$item->image}}" height="425px" alt="service image" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="single-service">
                            <div class="row">
                                <div class="col-md col-img text-right">
                                    <img src="{{$item->image}}" alt="service image" height="425px" class="img-fluid">
                                </div>
                                <div class="col-md">
                                    <div class="text-left pr-0 pr-md-3 pr-lg-6">
                                        <h3>{{$item->title}}</h3>
                                        <p>{{$item->excerpt}}</p>
                                        <div class="btn-wrap"><a href="#" class="btn btn-hover-fill"><i
                                                    class="icon-right-arrow"></i><span>Read more</span><i
                                                    class="icon-right-arrow"></i></a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

            </div>
        </div>
    </div>
    <!--//section single service -->


    <!--section faq-->
    {{--<div class="section bg-grey py-0">
        <div class="container-fluid px-0">
            <div class="row no-gutters">
                <div class="col-xl-6 banner-left bg-fullheight"
                     style="background-image: url({{asset('frontend/images/content/banner-left.jpg')}})"></div>
                <div class="col-xl-6">
                    <div class="faq-wrap px-15 px-lg-8">
                        <div class="title-wrap">
                            <h2 class="h1">Patient Information</h2>
                        </div>
                        <div class="nav nav-pills mt-2 mt-lg-3" role="tablist">
                            <a class="nav-link active" data-toggle="pill" href="#tab-A" role="tab">General</a>
                            <a class="nav-link" data-toggle="pill" href="#tab-B" role="tab">Urgent</a>
                        </div>
                        <div id="tab-content" class="tab-content mt-sm-2">
                            <div id="tab-A" class="tab-pane fade show active" role="tabpanel">
                                <div id="faqAccordion1" class="faq-accordion" data-children=".faq-item">
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem1"
                                           aria-expanded="true"><span>1.</span><span>How do I make an appointment?</span></a>
                                        <div id="faqItem1" class="collapse show faq-item-content" role="tabpanel">
                                            <div>
                                                <p>If you would like to make an appointment with one of our
                                                    practitioners, please contact our reception staff. Alternatively
                                                    you may book your appointments online. Every effort will be made
                                                    to accommodate your preferred time and choice of
                                                    practitioner. </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem2"
                                           aria-expanded="false" class="collapsed"><span>2.</span><span>How do I get a copy of my records to another provider? </span></a>
                                        <div id="faqItem2" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem3"
                                           aria-expanded="false" class="collapsed"><span>3.</span><span>Is there a charge for copies of my medical record? </span></a>
                                        <div id="faqItem3" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem4"
                                           aria-expanded="false" class="collapsed"><span>4.</span><span>How do I assure that my person I designate has access to my medical records? </span></a>
                                        <div id="faqItem4" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="tab-B" class="tab-pane fade" role="tabpanel">
                                <div id="faqAccordion2" class="faq-accordion" data-children=".faq-item">
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion2" href="#faqItem21"
                                           aria-expanded="true"><span>1.</span><span>How can I improve my oral hygiene?</span></a>
                                        <div id="faqItem21" class="collapse show faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion2" href="#faqItem22"
                                           aria-expanded="false" class="collapsed"><span>2.</span><span>How do I know if my teeth are healthy?</span></a>
                                        <div id="faqItem22" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion2" href="#faqItem23"
                                           aria-expanded="false" class="collapsed"><span>3.</span>Why are regular
                                            dental assessments so important?</a>
                                        <div id="faqItem23" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion2" href="#faqItem24"
                                           aria-expanded="false" class="collapsed"><span>4.</span><span>How often 1 should I visit my dentist?</span></a>
                                        <div id="faqItem24" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>
                                                    Everyone’s needs are different, so have a chat to your dentist
                                                    about how often you need to have your teeth checked by them
                                                    based on the condition of your mouth, teeth and gums. It’s
                                                    recommended that children see their dentist at least once a
                                                    year.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="#" class="btn mt-3" data-toggle="modal" data-target="#modalQuestionForm"><i
                                class="icon-right-arrow"></i><span>Ask Question</span><i
                                class="icon-right-arrow"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}
    <!--//section faq-->

    <!--section blog posts -->
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="title-wrap text-center text-md-left">
                        <h2 class="h1">Latest News</h2>
                        <div class="h-decor"></div>
                    </div>
                    <div class="blog-grid blog-grid-carousel js-blog-grid-carousel mt-md-3 mb-0 row">
                        @foreach ($news_blog as $item)
                            <div class="col-sm-6">
                                <div class="blog-post">
                                    <div class="post-image">
                                        <a href="{{route('blog.post.page',$item->slug)}}">
                                            <img src="{{$item->image}}" height="254" width="370" alt=""></a>
                                    </div>
                                    <div class="blog-post-info">
                                        <div class="post-date">{{$item->created_at->format('d')}}<span>{{$item->created_at->format('M,y')}}</span></div>
                                        <div>
                                            <h2 class="post-title"><a href="{{route('blog.post.page',$item->slug)}}">{{$item->title}}</a></h2>
                                        </div>
                                    </div>
                                    <div class="post-teaser">{{$item->excerpt}}
                                    </div>
                                    <div class="mt-2 mt-lg-3"><a href="#"
                                                                 class="btn btn-sm btn-hover-fill"><i
                                                class="icon-right-arrow"></i><span>Read more</span><i
                                                class="icon-right-arrow"></i></a></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4 mt-6 mt-lg-0">
                    <div class="testimonial-card">
                        <div class="h-sub">What People Says</div>
                        <h2 class="h1">Patient <span class="theme-color">Testimonials</span></h2>
                        <div class="testimonial-card-carousel js-testimonial-card-carousel">
                            <div>
                                <div class="testimonial-card-text">Am very impressed with you all as well as being
                                    highly proficient is absolutely adorable. I feel so relaxed in her capable hands
                                    and hope to be her patient for a very long time! You are a fantastic team and I
                                    feel very privileged to come to you all!!!
                                </div>
                                <div class="testimonial-card-author"><span class="testimonial-card-name">– Wilmer Stevenson, </span><span
                                        class="testimonial-card-position">Creative manager</span></div>
                            </div>
                            <div>
                                <div class="testimonial-card-text">“I did some research online for knee pain relief
                                    and that’s when I found MedAll Clinic. My experience here has been excellent. I
                                    am now able to exercise with less pain afterwards. I would definitely recommend
                                    this treatment to others with the same chronic knee pain”
                                </div>
                                <div class="testimonial-card-author"><span class="testimonial-card-name">– Wilmer Stevenson, </span><span
                                        class="testimonial-card-position">Creative manager</span></div>
                            </div>
                            <div>
                                <div class="testimonial-card-text">Am very impressed with you all as well as being
                                    highly proficient is absolutely adorable. I feel so relaxed in her capable hands
                                    and hope to be her patient for a very long time! You are a fantastic team and I
                                    feel very privileged to come to you all!!!
                                </div>
                                <div class="testimonial-card-author"><span class="testimonial-card-name">– Wilmer Stevenson, </span><span
                                        class="testimonial-card-position">Creative manager</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//section blog posts -->

    <!--section-->
    <div class="section">
        <div class="container-fluid px-0">
            <div class="banner-center bg-cover"
                 style="background-image: url({{asset('frontend/images/content/banner-center-02.jpg')}})">
                <div class="banner-center-caption text-center">
                    <div class="banner-center-text1 max-450-md">Online Appointments And Prescriptions</div>
                    <div class="banner-center-text4">You can now book a limited amount of doctors’ appointments
                        online
                    </div>
                    <a href="{{route('schedule')}}" class="btn btn-white mt-2 mt-sm-3 mt-lg-5"><i
                            class="icon-right-arrow"></i><span>Doctor Timetable</span><i
                            class="icon-right-arrow"></i></a>

                    <a href="{{route('schedule')}}" class="btn btn-white mt-2 mt-sm-3 mt-lg-5"><i
                            class="icon-right-arrow"></i><span>Doctor Timetable</span><i
                            class="icon-right-arrow"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!--//section-->

    <!--section-->
    <div class="section bg-grey-lg mt-0">
        <div class="container">
            <div class="title-wrap">
                <h2 class="h1">Exceptional Service, Exceptional Care</h2>
                <div class="h-decor"></div>
            </div>
            <div class="blog-grid-carousel js-exceptional-grid-carousel mt-md-3 mb-0 row">
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">01.</div>
                        <div class="icn-text-num-title">Premium Health Services</div>
                        <div class="icn-text-num-text">
                            <p>When you sit down with one of our pharmacists, you receive one hour of his/her
                                attention. Our pharmacist will listen to your concerns, conduct a thorough
                                medication review, and help you find a healthier you. Our pharmacist is here to help
                                you understand your health and well-being.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">01.</div>
                        <div class="icn-text-num-title">Premium Health Services</div>
                        <div class="icn-text-num-text">
                            <p>When you sit down with one of our pharmacists, you receive one hour of his/her
                                attention. Our pharmacist will listen to your concerns, conduct a thorough
                                medication review, and help you find a healthier you. Our pharmacist is here to help
                                you understand your health and well-being.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">01.</div>
                        <div class="icn-text-num-title">Premium Health Services</div>
                        <div class="icn-text-num-text">
                            <p>When you sit down with one of our pharmacists, you receive one hour of his/her
                                attention. Our pharmacist will listen to your concerns, conduct a thorough
                                medication review, and help you find a healthier you. Our pharmacist is here to help
                                you understand your health and well-being.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">01.</div>
                        <div class="icn-text-num-title">Premium Health Services</div>
                        <div class="icn-text-num-text">
                            <p>When you sit down with one of our pharmacists, you receive one hour of his/her
                                attention. Our pharmacist will listen to your concerns, conduct a thorough
                                medication review, and help you find a healthier you. Our pharmacist is here to help
                                you understand your health and well-being.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">01.</div>
                        <div class="icn-text-num-title">Premium Health Services</div>
                        <div class="icn-text-num-text">
                            <p>When you sit down with one of our pharmacists, you receive one hour of his/her
                                attention. Our pharmacist will listen to your concerns, conduct a thorough
                                medication review, and help you find a healthier you. Our pharmacist is here to help
                                you understand your health and well-being.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">02.</div>
                        <div class="icn-text-num-title">Main Focus of Our Private Clinic</div>
                        <div class="icn-text-num-text">
                            <p>Our patients receive personalized care that is affordable and attentive, with many of
                                them being with us since opening day in 1996. We are well tuned to providing the
                                best medical services for everyone, whether you’re passing through or have lived
                                here for years.</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm">
                    <div class="icn-text-num">
                        <div class="icn-text-num-number">03.</div>
                        <div class="icn-text-num-title">Receive Quality Care from Our Staff</div>
                        <div class="icn-text-num-text">
                            <ul class="marker-list-md-line">
                                <li>Maximizing technology for better outcomes</li>
                                <li>Personalized care, tailored to your needs</li>
                                <li>Focus on long-term health and prevention</li>
                                <li>Highest standards of customer service</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//section-->

    <!--section testimonials-->
    <div class="section bg-cover" id="testimonialsSection">
        <div class="container-fluid px-0">
            <div class="reviews-style3-wrap">
                <div class="reviews-left" style="background-image: url({{asset('images/content/testimonials-left.png')}})"></div>
                <div class="reviews-style3" style="background-image: url({{asset('images/content/bg-map.png')}})">
                    <div class="title-wrap text-center">
                        <div class="reviews-title-icon">“</div>
                        <h2 class="h1 reviews-title" data-title="Testimonials">Clinic Testimonials</h2>
                    </div>
                    <div class="js-reviews-carousel2 reviews-carousel">
                        <div class="review">
                            <p class="review-text">I would like to give you a special 'Thank You' to all of you for
                                the care
                                you've given. You were special to a part of our lives for the year we knew you all.
                                You were
                                very caring. Nurses like you are never forgotten. I just can't thank you enough.</p>
                            <p><span class="review-author">- Joseph Dunbar,</span> <span
                                    class="review-author-position">Carpenter</span>
                            </p>
                        </div>
                        <div class="review">
                            <p class="review-text">Today is my last day of infusion. But I know I will be back …not
                                as a
                                patient but a visitor. I have only positive things to say about the nurses at MedEra
                                here in
                                infusion and also on the 4th Floor.</p>
                            <p><span class="review-author">- Steven Roa,</span> <span
                                    class="review-author-position">Businesswoman</span>
                            </p>
                        </div>
                        <div class="review">
                            <p class="review-text">Am very impressed with you all as well as being highly proficient
                                is
                                absolutely adorable. I feel so relaxed in her capable hands and hope to be her
                                patient for a
                                very long time! You are a fantastic team!!!</p>
                            <p><span class="review-author">- Wilmer Stevenson,</span> <span
                                    class="review-author-position">Creative manager</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="reviews-right"
                     style="background-image: url({{asset('images/content/testimonials-right.png')}})"></div>
            </div>
        </div>
    </div>
    <!--//section testimonials-->

    <!--section call us-->
    <div class="section mt-5">
        <div class="container">
            <div class="banner-call">
                <div class="row no-gutters">
                    <div class="col-sm-5 col-lg-5 order-2 order-sm-1 mt-3 mt-md-0 text-center text-md-right">
                        <img src="{{asset('frontend/images/content/banner-callus.jpg')}}" alt="" class="shift-left-1">
                    </div>
                    <div class="col-sm-7 col-lg-7 col-lg-7 d-flex align-items-center order-1 order-sm-2">
                        <div class="text-center pt-2 pt-lg-8">
                            <h2>Looking for <br class="d-lg-none"> a <span
                                    class="theme-color">Certified Doctor?</span></h2>
                            <div class="h-decor"></div>
                            <p class="mt-sm-1 mt-lg-4 text-left text-sm-center max-575">We're always accepting new
                                patients! We believe in providing the best possible care to all our existing
                                patients and welcome new patients to sample the service we have to offer. </p>

                            <div class="mt-3 mt-lg-4">
                                <a href="#" class="banner-call-phone">
                                    <i class="icon-telephone"></i>
                                    {{get_static_option('contact_mobile_1')}}
                                </a><br>
                                <a href="#" class="banner-call-phone">
                                    <i class="icon-telephone"></i>
                                    {{get_static_option('contact_mobile_2')}}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--//section call us-->
    </div>
    <div class="modal modal-form modal-form-sm fade" id="modalQuestionForm">
        <div class="modal-dialog">
            <div class="modal-content">
                <button aria-label='Close' class='close' data-dismiss='modal'>
                    <i class="icon-error"></i>
                </button>
                <div class="modal-body">
                    <div class="modal-form">
                        <h3>Ask a Question</h3>
                        <form class="mt-15" id="questionForm" method="post" novalidate>
                            <div class="successform">
                                <p>Your message was sent successfully!</p>
                            </div>
                            <div class="errorform">
                                <p>Something went wrong, try refreshing and submitting the form again.</p>
                            </div>
                            <div class="input-group">
								<span>
								<i class="icon-user"></i>
							</span>
                                <input type="text" name="name" class="form-control" autocomplete="off"
                                       placeholder="Your Name*"/>
                            </div>
                            <div class="input-group">
								<span>
									<i class="icon-email2"></i>
								</span>
                                <input type="text" name="email" class="form-control" autocomplete="off"
                                       placeholder="Your Email*"/>
                            </div>
                            <div class="input-group">
								<span>
									<i class="icon-smartphone"></i>
								</span>
                                <input type="text" name="phone" class="form-control" autocomplete="off"
                                       placeholder="Your Phone"/>
                            </div>
                            <textarea name="message" class="form-control" placeholder="Your comment*"></textarea>
                            <div class="text-right mt-2">
                                <button type="submit" class="btn btn-sm btn-hover-fill">Ask Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal modal-form fade" id="modalBookingForm">
        <div class="modal-dialog">
            <div class="modal-content">
                <button aria-label='Close' class='close' data-dismiss='modal'>
                    <i class="icon-error"></i>
                </button>
                <div class="modal-body">
                    <div class="modal-form">
                        <h3>Book an Appointment</h3>
                        <form class="mt-15" id="bookingForm" method="post" novalidate>
                            <div class="successform">
                                <p>Your message was sent successfully!</p>
                            </div>
                            <div class="errorform">
                                <p>Something went wrong, try refreshing and submitting the form again.</p>
                            </div>
                            <div class="input-group">
								<span>
								<i class="icon-user"></i>
							</span>
                                <input type="text" name="bookingname" class="form-control" autocomplete="off"
                                       placeholder="Your Name*"/>
                            </div>
                            <div class="row row-xs-space mt-1">
                                <div class="col-sm-6">
                                    <div class="input-group">
										<span>
											<i class="icon-email2"></i>
										</span>
                                        <input type="text" name="bookingemail" class="form-control" autocomplete="off"
                                               placeholder="Your Email*"/>
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-1 mt-sm-0">
                                    <div class="input-group">
										<span>
											<i class="icon-smartphone"></i>
										</span>
                                        <input type="text" name="bookingphone" class="form-control" autocomplete="off"
                                               placeholder="Your Phone"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row row-xs-space mt-1">
                                <div class="col-sm-6">
                                    <div class="input-group">
										<span>
											<i class="icon-birthday"></i>
										</span>
                                        <input type="text" name="bookingage" class="form-control" autocomplete="off"
                                               placeholder="Your age"/>
                                    </div>
                                </div>
                            </div>
                            <div class="selectWrapper input-group mt-1">
								<span>
									<i class="icon-tooth"></i>
								</span>
                                <select name="bookingservice" class="form-control">
                                    <option selected="selected" disabled="disabled">Select Service</option>
                                    <option value="Cosmetic Dentistry">Cosmetic Dentistry</option>
                                    <option value="General Dentistry">General Dentistry</option>
                                    <option value="Orthodontics">Orthodontics</option>
                                    <option value="Children`s Dentistry">Children`s Dentistry</option>
                                    <option value="Dental Implants">Dental Implants</option>
                                    <option value="Dental Emergency">Dental Emergency</option>
                                </select>
                            </div>
                            <div class="input-group flex-nowrap mt-1">
								<span>
									<i class="icon-calendar2"></i>
								</span>
                                <div class="datepicker-wrap">
                                    <input name="bookingdate" type="text" class="form-control datetimepicker"
                                           placeholder="Date" readonly>
                                </div>
                            </div>
                            <div class="input-group flex-nowrap mt-1">
								<span>
									<i class="icon-clock"></i>
								</span>
                                <div class="datepicker-wrap">
                                    <input name="bookingtime" type="text" class="form-control timepicker"
                                           placeholder="Time">
                                </div>
                            </div>
                            <textarea name="bookingmessage" class="form-control" placeholder="Your comment"></textarea>
                            <div class="text-right mt-2">
                                <button type="submit" class="btn btn-sm btn-hover-fill">Book now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
