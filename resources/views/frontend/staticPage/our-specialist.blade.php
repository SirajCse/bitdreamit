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
                        <span>Our Specialists</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section-->
        <div class="section page-content-first">
            <div class="container">
                <div class="text-center mb-2  mb-md-3 mb-lg-4">
                    <div class="h-sub theme-color">Meet the Team</div>
                    <h1>Our Specialists</h1>
                    <div class="h-decor"></div>
                </div>
            </div>
            <div class="container">
                <div class="text-center mb-2 mb-md-3">
                    <p>At Medin Dental Clinic we strive to give you the best possible treatment and experience to help<br>you achieve your dental goals</p>
                </div>
                <div class="filters-by-category mb-2">
                    <ul class="option-set justify-content-center" data-option-key="filter">
                        <li><a href="#filter" data-option-value="*" class="selected">All</a></li>
                        @foreach ($doctors as $department =>$value)
                            <li><a href="#filter" data-option-value=".category{{$loop->index}}">{{$department}}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="gallery-specialist gallery-isotope" id="gallery-specialist">
                    @foreach ($doctors as $key=>$value)
                        @php
                            $category="category".$loop->index;
                        @endphp
                    @foreach ($value as $k=>$doctor)
                            @php
                                $social_media=json_decode($doctor->social_media);
                            @endphp
                            <div class="gallery-item {{$category}}">
                                <div class="doctor-box text-center">
                                    <div class="doctor-box-photo">
                                        <a href="{{route('doctor.page',$doctor->slug)}}">
                                            <img src="{{asset(url('/').$doctor->profile_image)}}" class="img-fluid" alt=""></a>
                                    </div>
                                    <h5 class="doctor-box-name">
                                        <a href="{{route('doctor.page',$doctor->slug)}}">{{$doctor->name}}</a></h5>
                                    <div class="doctor-box-position">{{$doctor->designation}}</div>
                                    <div class="doctor-box-text">
                                        <p>{{$doctor->short_designation}}</p>
                                    </div>
                                    <div class="doctor-box-bottom">
                                        @if (isset($social_media->Mobile))
                                            <div class="doctor-box-phone">
                                                <i class="icon-telephone"></i>
                                                <a href="tel:{{$social_media->Mobile}}">{{$social_media->Mobile}}</a>
                                            </div>
                                        @endif

                                        <div class="doctor-box-social">
                                            @if (isset($social_media->Facebook))
                                                <a href="{!! $social_media->Facebook !!}" target="blank" class="hovicon">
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


                    @endforeach
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section-->
        {{--<div class="section">
            <div class="container">
                <div class="title-wrap text-center">
                    <h2 class="h1">Specialist Dental Practice</h2>
                    <div class="h-decor"></div>
                </div>
                <div class="text-center">
                    <p class="max-900">Our dentists are committed to improving your general dental health and restoring your smile. We are a specialist dental practice also offering the best and most affordable dental implants for your oral health and rehabilitation. Make a FREE dental implants consultation and assessment for a personal treatment plan and meet our friendly and professional staff.</p>
                    <a href="#" class="btn mt-3" data-toggle="modal" data-target="#modalBookingForm"><i class="icon-right-arrow"></i><span>Booking a visit</span><i class="icon-right-arrow"></i></a>
                </div>
            </div>
        </div>--}}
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

