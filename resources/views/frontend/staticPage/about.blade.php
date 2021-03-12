@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Home')

{{-- vendor styles --}}
@section('vendor-styles')

@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    {{--@include('frontend.header.quick-link')--}}

    <div class="page-content">

        <!--quick links-->
    @include('frontend.header.quick-link')
    <!--//quick links-->
        <!--section-->
        <div class="section mt-0">
            <div class="breadcrumbs-wrap">
                <div class="container">
                    <div class="breadcrumbs">
                        <a href="{{route('home')}}">Home</a>
                        <span>About Us</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section main-->
        <div class="section page-content-first">
            <div class="container">
                <div class="text-center mb-2  mb-md-3 mb-lg-4">
                    <div class="h-sub theme-color">{{get_static_option('about_page_main_section_subtitle')}}</div>
                    <h1>{{get_static_option('about_page_main_section_title')}}</h1>
                    <div class="h-decor"></div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 text-center text-lg-left pr-md-4">
                        {{--loop for image in array--}}
                        @foreach(explode(',',get_static_option('about_page_main_section_image')) as $image)
                            @if ($loop->first)
                                <img src="{{url('/').$image}}" class="w-100" alt="">
                                <div class="row mt-3">
                                    @elseif($loop->last)
                                        <div class="col-6 pt-1 pb-1">
                                            <img src="{{url('/').$image}}" class="w-100" alt="">
                                        </div>
                                </div>
                            @else
                                <div class="col-6 pt-1 pb-1">
                                    <img
                                        src="{{url('/').$image}}"
                                        class="w-100" alt="">
                                </div>
                            @endif
                        @endforeach


                    </div>
                    <div class="col-lg-6 mt-3 mt-lg-0">
                        {!! get_static_option('about_page_main_description') !!}
                        <div class="mt-3 mt-md-7"></div>
                        @if(get_static_option('about_page_banner_section')=='on')
                            {{--Statement--}}
                            @if (!is_null(get_static_option('mission_description')))
                                <h3><span class="theme-color">Mission</span></h3>
                                <div class="mt-0 mt-md-4 pb-2">
                                    {!! get_static_option('mission_description') !!}
                                </div>
                            @endif

                            @if (!is_null(get_static_option('vision_description')))
                                <h3><span class="theme-color">Vision</span></h3>
                                <div class="mt-0 mt-md-4 mb-2">
                                    {!! get_static_option('vision_description') !!}
                                </div>
                            @endif

                            @if (!is_null(get_static_option('principle_description')))
                                <h3><span class="theme-color">Principle</span></h3>
                                <div class="mt-0 mt-md-4 mb-2">
                                    {!! get_static_option('principle_description') !!}
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section advantages-->
                <div class="section">
                    <div class="container">
                        <div class="container-fluid px-0">
                            <div class="row no-gutters">
                                <div class="col-xl-6 bg-grey">
                                    <div class="max-670 mx-lg-auto px-15">
                                        <div class="title-wrap">
                                            <h2 class="h1"><span class="theme-color">{{get_static_option('about_page_advantages_title')}}</span></h2>
                                        </div>
                                        <div class="mt-lg-5"></div>
                                        <div class="row">
                                            <div class="col-sm-7">
                                                <ul class="marker-list-md">
                                                    @foreach (json_decode(get_static_option('about_page_advantage_list')) as $item)
                                                        @if ($loop->odd)
                                                                <li>{{$item->list}}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div class="col-sm-5 mt-1 mt-sm-0">
                                                <ul class="marker-list-md">
                                                    @foreach (json_decode(get_static_option('about_page_advantage_list')) as $item)
                                                        @if ($loop->even)
                                                            <li>{{$item->list}}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 banner-left bg-full" style="background-image: url({{asset(get_static_option('about_page_advantage_image'))}})"></div>

                            <div>
                        </div>
                    </div>
                </div>
        <!--//section-->
        <!--section key Feature-->
    {{--<div class="section">
        <div class="container">
            <div class="title-wrap text-center">
                <div class="h-sub theme-color">Motivation is easy</div>
                <h2 class="h1">Our Core Values</h2>
                <div class="h-decor"></div>
            </div>
            <div class="row js-icn-carousel icn-carousel flex-column flex-sm-row text-center text-sm-left" data-slick='{"slidesToShow": 3, "responsive":[{"breakpoint": 1024,"settings":{"slidesToShow": 2}}]}'>
                <div class="col-md">
                    <div class="icn-text">
                        <div class="icn-text-simple"><i class="icon-innovation"></i></div>
                        <div>
                            <h5 class="icn-text-title">Innovation</h5>
                            <p>Embrace change, encourage invention and continually remain at the forefront of advances in oral health for the good of our patients</p>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="icn-text">
                        <div class="icn-text-simple"><i class="icon-compassion"></i></div>
                        <div>
                            <h5 class="icn-text-title">Compassion</h5>
                            <p>Demonstrate caring and sensitivity for the diverse backgrounds of our patients and colleagues and generosity in our communities</p>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="icn-text">
                        <div class="icn-text-simple"><i class="icon-integrity"></i></div>
                        <div>
                            <h5 class="icn-text-title">Integrity</h5>
                            <p>Adhere to high ethical and professional standards, demonstrating commitment to our responsibilities with trust, honesty and respect for all</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>--}}
    <!--//section-->
        <!--Banner section -->
    {{--<div class="section">
        <div class="container-fluid px-0">
            <div class="banner-center bg-cover" style="background-image: url({{asset('frontend/images/content/banner-center.jpg')}})">
                <div class="banner-center-caption text-center">
                    <div class="banner-center-text1">Get the Smile You've Always Wanted!</div>
                    <div class="banner-center-text2">We strive to provide the highest quality dental treatment at reasonable fees</div>
                    <a href="#" class="btn btn-white mt-5" data-toggle="modal" data-target="#modalBookingForm"><i class="icon-right-arrow"></i><span>Request an Appointment</span><i class="icon-right-arrow"></i></a>
                </div>
            </div>
        </div>
    </div>--}}
    <!--section-->
        <!--section Office-->
        <div class="section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="title-wrap">
                            <h2 class="h1">{{get_static_option('about_page_office_title')}} </h2>
                            <div class="h-decor"></div>
                        </div>
                        <p>{{get_static_option('about_page_office_short_description')}}</p>
                        <div class="mt-4"></div>
                        <h3>Amenities</h3>
                        <div class="mt-lg-4"></div>
                        <ul class="marker-list-md">
                            @if (!is_null(get_static_option('about_page_amenities_list')))
                                @foreach (json_decode(get_static_option('about_page_amenities_list')) as $item)
                                    <li>{{$item->list}}</li>
                                @endforeach
                            @endif

                        </ul>
                    </div>
                    <div class="col-lg-8 mt-4 mt-lg-0">
                        <div class="slider-gallery">
                            <ul class="slider-gallery-main list-unstyled js-slider-gallery-main">
                                @foreach(explode(',',get_static_option('about_page_office_section_image')) as $image)
                                    <li><img src="{{url('/').$image}}" alt=""></li>
                                @endforeach
                            </ul>
                            <ul class="slider-gallery-thumbs list-unstyled js-slider-gallery-thumbs">
                                @foreach(explode(',',get_static_option('about_page_office_section_image')) as $image)
                                    <li><img src="{{url('/').$image}}" alt=""></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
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

