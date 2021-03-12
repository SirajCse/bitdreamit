@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Schedule')

{{-- vendor styles --}}
@section('vendor-styles')

@endsection

{{-- page styles --}}
@section('page-styles')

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
                        <span>Doctors Timetable</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section-->
        <div class="section page-content-first">
            <div class="container">
                <div class="text-center mb-2  mb-md-3 mb-lg-4">
                    <div class="h-sub theme-color">Doctors Schedule</div>
                    <h1>Doctors Timetable</h1>
                    <div class="h-decor"></div>
                </div>
            </div>
            <div class="container">
                <div class="text-center mb-4 mb-md-5 max-900">
                    <p>Need to make a pediatric dentist appointment this week? Use our Timetable to find dentists you
                        who take your insurance. It’s simple to check their availabilities here. </p>
                </div>

                <div class="nav nav-pills justify-content-center" role="tablist">
                    <a class="nav-link active" data-toggle="pill" href="#tab-A" role="tab" aria-expanded="true">Medicine</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-B" role="tab" aria-expanded="false">Neuro Medicine</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-C" role="tab" aria-expanded="false">Medicine & Rheumatology</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-D" role="tab" aria-expanded="false">Cardiology & Diabetologist</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-E" role="tab" aria-expanded="false">Medicine & Diabetologist</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-F" role="tab" aria-expanded="false">Nephrology (kidney)</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-G" role="tab" aria-expanded="false">Gynecology & Obstetrics</a>
                    <a class="nav-link" data-toggle="pill" href="#tab-H" role="tab" aria-expanded="false">Ophthalmology (Eye)</a>
                </div>
                <div id="tab-content" class="tab-content mt-3 mt-md-4">
                    <div id="tab-A" class="tab-pane fade show active" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-1" style="top: -1px; height: 166px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. Probal Sutradhar</div>
                                                    <div class="doctor-position">Consultant Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                            <li class="doctor-card" data-start="12:15" data-end="16:15"
                                                data-event="event-2" style="top: 168px; height: 170px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Shafiujjaman Shafi</div>
                                                    <div class="doctor-position">Medicine</div>
                                                    <div class="doctor-time">04.00pm-08.30pm</div>
                                                </a>
                                            </li>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-1" style="top: -1px; height: 166px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. Probal Sutradhar</div>
                                                    <div class="doctor-position">Consultant Medicine</div>
                                                    <div class="doctor-time">03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                            <li class="doctor-card" data-start="12:15" data-end="16:15"
                                                data-event="event-3" style="top: 168px; height: 170px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Shafiujjaman Shafi</div>
                                                    <div class="doctor-position">Medicine</div>
                                                    <div class="doctor-time">04.00pm-08.30pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. Probal Sutradhar</div>
                                                    <div class="doctor-position">Consultant Medicine</div>
                                                    <div class="doctor-time">03.00 pm-08.00pm</div>
                                                </a>
                                            </li>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-2" style="top: -1px; height: 166px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. Probal Sutradhar</div>
                                                    <div class="doctor-position">Consultant Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                            <li class="doctor-card" data-start="12:15" data-end="16:15"
                                                data-event="event-3" style="top: 170px; height: 166px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Shafiujjaman Shafi</div>
                                                    <div class="doctor-position">Medicine</div>
                                                    <div class="doctor-time">04.00pm-08.30pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-1" style="top: -1px; height: 166px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. Probal Sutradhar</div>
                                                    <div class="doctor-position">Consultant Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                            <li class="doctor-card" data-start="12:15" data-end="16:15"
                                                data-event="event-3" style="top: 170px; height: 166px;">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Shafiujjaman Shafi</div>
                                                    <div class="doctor-position">Medicine</div>
                                                    <div class="doctor-time">04.00pm-08.30pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}" alt=""></div>
                                                    <div class="doctor-name">Dr. Probal Sutradhar</div>
                                                    <div class="doctor-position">Consultant Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>

                                        </ul>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-B" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}" alt="">
                                                    </div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo">
                                                        <img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            {{--<li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>--}}

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            {{--<li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>--}}

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>
                                            {{--<li class="doctor-card" data-start="8:00" data-end="13:00" data-event="event-2">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-02-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Ruhul Aminr</div>
                                                    <div class="doctor-position">Neuro Medicine</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>--}}

                                        </ul>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-C" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Tauhidul Islam Tuhin</div>
                                                    <div class="doctor-position"> Medicine & Rheumatology</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Tauhidul Islam Tuhin</div>
                                                    <div class="doctor-position"> Medicine & Rheumatology</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Tauhidul Islam Tuhin</div>
                                                    <div class="doctor-position"> Medicine & Rheumatology</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Tauhidul Islam Tuhin</div>
                                                    <div class="doctor-position"> Medicine & Rheumatology</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Tauhidul Islam Tuhin</div>
                                                    <div class="doctor-position"> Medicine & Rheumatology</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Tauhidul Islam Tuhin</div>
                                                    <div class="doctor-position"> Medicine & Rheumatology</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>

                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-D" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Zainal Abedin Jewel</div>
                                                    <div class="doctor-position"> Cardiology & Diabetologist</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Zainal Abedin Jewel</div>
                                                    <div class="doctor-position"> Cardiology & Diabetologist</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Zainal Abedin Jewel</div>
                                                    <div class="doctor-position"> Cardiology & Diabetologist</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Zainal Abedin Jewel</div>
                                                    <div class="doctor-position"> Cardiology & Diabetologist</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Zainal Abedin Jewel</div>
                                                    <div class="doctor-position"> Cardiology & Diabetologist</div>
                                                    <div class="doctor-time" >03.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>

                                        </ul>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-E" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Mostofa Alam Bony</div>
                                                    <div class="doctor-position"> Medicine & Diabetologist</div>
                                                    <div class="doctor-time" >04.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Mostofa Alam Bony</div>
                                                    <div class="doctor-position"> Medicine & Diabetologist</div>
                                                    <div class="doctor-time" >04.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Mostofa Alam Bony</div>
                                                    <div class="doctor-position"> Medicine & Diabetologist</div>
                                                    <div class="doctor-time" >04.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Mostofa Alam Bony</div>
                                                    <div class="doctor-position"> Medicine & Diabetologist</div>
                                                    <div class="doctor-time" >04.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Mostofa Alam Bony</div>
                                                    <div class="doctor-position"> Medicine & Diabetologist</div>
                                                    <div class="doctor-time" >04.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Md.Mostofa Alam Bony</div>
                                                    <div class="doctor-position"> Medicine & Diabetologist</div>
                                                    <div class="doctor-time" >04.00 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>

                                        </ul>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-F" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Sushanta Kumar Barmon</div>
                                                    <div class="doctor-position"> Nephrology</div>
                                                    <div class="doctor-time" >10.30 am-12.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-G" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Nilufa Yeasmin Shilpi</div>
                                                    <div class="doctor-position"> gynaecology & Obstetrics </div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Nilufa Yeasmin Shilpi</div>
                                                    <div class="doctor-position"> gynaecology & Obstetrics </div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Nilufa Yeasmin Shilpi</div>
                                                    <div class="doctor-position"> gynaecology & Obstetrics </div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Nilufa Yeasmin Shilpi</div>
                                                    <div class="doctor-position"> gynaecology & Obstetrics </div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Nilufa Yeasmin Shilpi</div>
                                                    <div class="doctor-position"> gynaecology & Obstetrics </div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. Nilufa Yeasmin Shilpi</div>
                                                    <div class="doctor-position"> gynaecology & Obstetrics </div>
                                                    <div class="doctor-time" >03.30 pm-08.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>

                                        </ul>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="tab-H" class="tab-pane fade" role="tabpanel">
                        <div class="cd-schedule loading">
                            {{--<div class="timeline">
                                <div class="timeline-top-info"><span>Hours</span></div>
                                <ul>
                                    <li><span>08:00</span></li>
                                    <li><span>09:00</span></li>
                                    <li><span>10:00</span></li>
                                    <li><span>11:00</span></li>
                                    <li><span>12:00</span></li>
                                    <li><span>13:00</span></li>
                                    <li><span>14:00</span></li>
                                    <li><span>15:00</span></li>
                                    <li><span>16:00</span></li>
                                    <li><span>17:00</span></li>
                                    <li><span>18:00</span></li>
                                    <li><span>19:00</span></li>
                                </ul>
                            </div>--}}
                            <div class="events">
                                <ul>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Saturday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Mosaddeka Islam Rupsha</div>
                                                    <div class="doctor-position"> Ophthalmologist (Eye) </div>
                                                    <div class="doctor-time" >04.30 pm-07.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Sunday</span></div>
                                        <ul>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Monday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Mosaddeka Islam Rupsha</div>
                                                    <div class="doctor-position"> Ophthalmologist (Eye) </div>
                                                    <div class="doctor-time" >04.30 pm-07.00pm</div>
                                                </a>
                                            </li>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Tuesday</span></div>
                                        <ul>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Wednesday</span></div>
                                        <ul>
                                            <li class="doctor-card" data-start="08:00" data-end="12:00"
                                                data-event="event-3">
                                                <a href="{{route('doctor.page','doctor')}}">
                                                    <div class="doctor-photo"><img src="{{asset('frontend/images/content/doctop-03-sm.jpg')}}"
                                                                                   alt=""></div>
                                                    <div class="doctor-name">Dr. ASM Mosaddeka Islam Rupsha</div>
                                                    <div class="doctor-position"> Ophthalmologist (Eye) </div>
                                                    <div class="doctor-time" >04.30 pm-07.00pm</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Thursday</span></div>
                                        <ul>

                                        </ul>
                                    </li>
                                    <li class="events-group">
                                        <div class="schedule-top-info"><span>Friday</span></div>
                                        <ul>

                                        </ul>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--//section-->
        </div>
    </div>
@endsection

<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script src="{{asset('frontend/vendor/schedule/schedule.js')}}"></script>
@endsection
<!-- END: Page JS-->

