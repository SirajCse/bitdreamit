@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Home')

{{-- vendor styles --}}
@section('vendor-styles')

@endsection

{{-- page styles --}}
@section('page-styles')
    <link href="{{asset('frontend/vendor/twentytwenty/twentytwenty.css')}}" rel="stylesheet">
@endsection

@section('content')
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
                        <a href="{{route('specialist')}}">Our Specialists</a>
                        <span>{{$doctor->name}}</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section-->
        <div class="section page-content-first">
            <div class="container mt-6">
                <div class="row">
                    <div class="col-md">
                        <div class="doctor-page-photo text-center">
                            <img src="{{asset(url('/').$doctor->profile_image)}}" class="img-fluid" alt="">
                        </div>
                        <div class="mt-3 mt-md-5"></div>
                        <table class="table doctor-page-table">
                            <tr>
                                <td>Speciality</td>
                                <td>{{$doctor->department->name}}</td>
                            </tr>
                            <tr>
                                <td>Degrees</td>
                                @php
                                    $jsonDegree=json_decode($doctor->degree)
                                @endphp
                                @if (isset($jsonDegree))
                                    <td>
                                        <ul class="marker-list-md">
                                            @foreach($jsonDegree as $degree )
                                                <li>{{$degree->name}}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>Areas of Expertise</td>
                                @php
                                    $area=explode(',',$doctor->area_of_expertise)
                                @endphp
                                @if (isset($area))
                                    <td>
                                        <ul class="marker-list-md">
                                            @foreach($area as $area )
                                                <li>{{ ucfirst($area) }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>Office</td>
                                <td>{{$doctor->office}}</td>
                            </tr>
                            <tr>
                                <td>Gender</td>
                                <td>{{ucfirst($doctor->gender)}}</td>
                            </tr>

                            @php
                                $jsonSchedule=json_decode($doctor->schedule)
                            @endphp

                            @if (isset($jsonSchedule))
                                @foreach($jsonSchedule as $key =>$value )

                                    <tr>
                                        @if ($loop->first)
                                            <td>Working Time:</td>
                                        @else
                                            <td></td>
                                        @endif


                                        <td>
                                            <div class="schedule-row">
                                                <span>
                                                    <span>{{ucfirst($key)}}</span>
                                                    <span>{{$value}}</span>
                                                </span>
                                            </div>
                                        </td>

                                    </tr>

                                @endforeach
                            @endif

                        </table>
                    </div>
                    <div class="col-lg-8 mt-4 mt-lg-0">
                        <div class="doctor-info mb-3 mb-lg-4">
                            <div class="doctor-info-name">
                                <h3>{{$doctor->name}}</h3>
                                <h6>{{$doctor->designation}}</h6>
                            </div>
                            @php
                                $social_media_profile=json_decode($doctor->social_media);
                            @endphp
                            @if (isset($social_media_profile->Mobile))
                                <div class="doctor-info-phone">
                                    <i class="icon-telephone"></i>
                                    <a href="tel:{{$social_media_profile->Mobile}}">{{$social_media_profile->Mobile}}</a>
                                </div>
                            @endif

                            <div class="doctor-info-social">
                                @if (isset($social_media_profile->Facebook))
                                    <a href="{!! $social_media_profile->Facebook !!}" target="blank" class="hovicon">
                                        <i class="icon-facebook-logo"></i>
                                    </a>
                                @endif
                                @if (isset($social_media_profile->Email))
                                    <a href="mailto:{{$social_media_profile->Email}}" class="hovicon">
                                        <i class="icon-black-envelope"></i>
                                    </a>
                                @endif

                            </div>

                        </div>
                        {!! $doctor->description !!}
                        <div class="mt-4 mt-lg-6"></div>
                        <div class="collapse-wrap d-flex" data-toggle="collapse" data-target="#tab1">
                            <h5 class="collapse-title">Treatments of <span class="theme-color text-nowrap">{{$doctor->name}}</span></h5>
                            <div class="ml-auto"><i class="icon-bottom"></i></div>
                        </div>
                        <div id="tab1" class="collapse show">
                            <div class="pb-4 pb-lg-6">
                                <div class="row row-sm-space pt-2">
                                    @php
                                        $service_image=explode(',',$doctor->image)
                                    @endphp
                                    @foreach($service_image as $service)

                                        @if (strlen($service) >10)
                                            <div class="col-sm-4"><img src="{{asset(url('/').$service)}}" class="img-fluid" alt=""></div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        {{--<div class="collapse-wrap d-flex" data-toggle="collapse" data-target="#tab2">
                            <h5 class="collapse-title">What Patients Say</h5>
                            <div class="ml-auto"><i class="icon-bottom"></i></div>
                        </div>
                        <div id="tab2" class="collapse show">
                            <div class="pb-4">
                                <div class="doctor-review-row mb-1">
                                    <div class="star-rating"><span><i class="icon-star"></i><i class="icon-star"></i><i class="icon-star"></i><i class="icon-star"></i><i class="icon-star"></i></span></div>
                                    <div class="testimonial-author"><span class="testimonial-name">- Wilmer Stevenson,</span> <span class="testimonial-position">Creative manager</span></div>
                                </div>
                                <p>When asked what makes dentistry so rewarding, he said "My job is rewarding because sometimes even the simplest treatment can change the patient's confidence in himself/herself and I feel that I am part of a larger global healthcare promotion program."</p>
                            </div>
                        </div>--}}
                        <div class="d-flex flex-column flex-sm-row mt-lg-2">
                            <a href="#" class="btn" data-toggle="modal" data-target="#modalBookingForm"><i class="icon-right-arrow"></i><span>Book Consultation</span><i class="icon-right-arrow"></i></a>
                            <a href="{{route('schedule')}}" class="btn "><i class="icon-right-arrow"></i><span>Timetable</span><i class="icon-right-arrow"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <div class="section">
            <div class="container">
                <div class="title-wrap text-center">
                    <h2 class="h1">Our Spesialists</h2>
                    <div class="h-decor"></div>
                </div>
                <div class="row specialist-carousel js-specialist-carousel">
                    @foreach ($all_doctor as $doc)
                        <div class="col-sm-6 col-md-4">
                            <div class="doctor-box text-center">
                                <div class="doctor-box-photo">
                                    <a href="{{route('doctor.page',$doc->slug)}}">
                                        <img src="{{asset(url('/').$doc->profile_image)}}" class="img-fluid" alt=""></a>
                                </div>
                                <h5 class="doctor-box-name"><a href="{{route('doctor.page',$doc->slug)}}">{{$doc->name}}</a></h5>
                                <div class="doctor-box-position">{{$doc->department->name}}</div>
                                <div class="doctor-box-text">
                                    <p>{{$doc->short_description}}</p>
                                </div>
                                @php
                                    $social_media=json_decode($doc->social_media);
                                @endphp
                                <div class="doctor-box-bottom">
                                    @if (isset($social_media->Mobile))
                                        <div class="doctor-box-phone">
                                            <i class="icon-telephone"></i>
                                            <a href="tel:{{$social_media->Mobile}}">{{$social_media->Mobile}}</a>
                                        </div>
                                    @endif

                                        <div class="doctor-box-social">
                                            @if (isset($social_media->Facebook))
                                                <a href="{!! $social_media->Facebook !!}" target="blank"
                                                   class="hovicon">
                                                    <i class="icon-facebook-logo"></i>
                                                </a>
                                            @endif
                                            @if (isset($social_media->Email))
                                                <a href="mailto:{{$social_media->Email}}" class="hovicon">
                                                    <i class="icon-black-envelope"></i>
                                                </a>
                                            @endif

                                        </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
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
                        <form class="mt-15" id="bookingForm" method="post" novalidate="novalidate">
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
                                <input type="text" name="bookingname" class="form-control" autocomplete="off" placeholder="Your Name*" />
                            </div>
                            <div class="row row-xs-space mt-1">
                                <div class="col-sm-6">
                                    <div class="input-group">
										<span>
											<i class="icon-email2"></i>
										</span>
                                        <input type="text" name="bookingemail" class="form-control" autocomplete="off" placeholder="Your Email*" />
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-1 mt-sm-0">
                                    <div class="input-group">
										<span>
											<i class="icon-smartphone"></i>
										</span>
                                        <input type="text" name="bookingphone" class="form-control" autocomplete="off" placeholder="Your Phone" />
                                    </div>
                                </div>
                            </div>
                            <div class="row row-xs-space mt-1">
                                <div class="col-sm-6">
                                    <div class="input-group">
										<span>
											<i class="icon-birthday"></i>
										</span>
                                        <input type="text" name="bookingage" class="form-control" autocomplete="off" placeholder="Your age" />
                                    </div>
                                </div>
                            </div>
                            <div class="selectWrapper input-group mt-1">
								<span>
									<i class="icon-tooth"></i>
								</span>
                                <select name="bookingservice" class="form-control">
                                    <option selected="selected" disabled="disabled">Select Service</option>
                                    @foreach ($all_department as $item)
                                        <option value="{{$item->slug}}">{{$item->name}}</option>
                                    @endforeach

                                </select>
                            </div>
                            <div class="input-group flex-nowrap mt-1">
								<span>
									<i class="icon-calendar2"></i>
								</span>
                                <div class="datepicker-wrap">
                                    <input name="bookingdate" type="text" class="form-control datetimepicker" placeholder="Date" readonly="readonly">
                                </div>
                            </div>
                            <div class="input-group flex-nowrap mt-1">
								<span>
									<i class="icon-clock"></i>
								</span>
                                <div class="datepicker-wrap">
                                    <input name="bookingtime" type="text" class="form-control timepicker" placeholder="Time">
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

    <script src="{{asset('frontend/vendor/twentytwenty/jquery.event.move.js')}}"></script>
    <script src="{{asset('frontend/vendor/twentytwenty/jquery.twentytwenty.js')}}"></script>
    <script src="{{asset('frontend/vendor/isotope/isotope.pkgd.min.js')}}"></script>
@endsection
<!-- END: Page JS-->

