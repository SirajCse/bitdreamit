
@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title',('Service | '.$service->title))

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
                        <a href="{{route('services')}}">Services</a>
                        <span>{{$service->title}}</span>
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
                        <ul class="services-nav flex-column flex-nowrap">
                            @foreach ($serviceCategory as $category)
                            <li class="nav-item">
                                <a class="nav-link" href="#submenu{{$loop->index}}" data-toggle="collapse" data-target="#submenu{{$loop->index}}">{{$category->name}}</a>
                                <div class="change-show-collapse collapse" id="submenu{{$loop->index}}">
                                    <ul class="flex-column nav">
                                        @foreach ($category->services as $ser)
                                        <li class="nav-item">
                                            <a class="nav-link @if (url()->current()==route('service.page',$ser->slug)) active  @endif " href="{{route('service.page',$ser->slug)}}">{{$ser->title}}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        <div class="row d-flex flex-column flex-sm-row flex-md-column mt-3">
                            <div class="col-auto col-sm col-md-auto">
                                <div class="contact-box contact-box-1">
                                    <h5 class="contact-box-title">Working Time</h5>
                                    <ul class="icn-list">
                                        <li><i class="icon-clock"></i>
                                            Sat-Fri (Everyday) <br>08:00 AM - 10:00 PM
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-auto col-sm col-md-auto">
                                <div class="contact-box contact-box-2">
                                    <h5 class="contact-box-title">Contact Info</h5>
                                    <ul class="icn-list">
                                        <li><i class="icon-telephone"></i>
                                            <div class="d-flex flex-wrap">
                                                <span>Mobile:&nbsp;&nbsp;</span>
                                                <span>{{get_static_option('contact_mobile_1')}}</span><br>
                                                <span>{{get_static_option('contact_mobile_2')}}</span><br>
                                                <span>Phone: {{get_static_option('contact_phone')}}</span>
                                            </div>
                                        </li>
                                        <li><i class="icon-black-envelope"></i><a href="mailto:{{get_static_option('contact_email')}}">{{get_static_option('contact_email')}}</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                       {{-- <div class="question-box mt-3">
                            <h5 class="question-box-title">Ask the Experts</h5>
                            <form id="questionForm" method="post" novalidate>
                                <div class="successform">
                                    <p>Your message was sent successfully!</p>
                                </div>
                                <div class="errorform">
                                    <p>Something went wrong, try refreshing and submitting the form again.</p>
                                </div>
                                <input type="text" class="form-control" name="name" placeholder="Your name*">
                                <input type="text" class="form-control" name="email" placeholder="E-mail*">
                                <input type="text" class="form-control" name="phone" placeholder="Phone">
                                <textarea class="form-control" name="message" placeholder="Question*"></textarea>
                                <button type="submit" class="btn btn-sm btn-hover-fill mt-15"><i class="icon-right-arrow"></i><span>Ask Now</span><i class="icon-right-arrow"></i></button>
                            </form>
                        </div>--}}
                    </div>
                    <div class="col-md-8 col-lg-9 mt-4 mt-md-0">
                        <div class="title-wrap">
                            <h1>{{$service->title}}</h1></div>
                        <div class="service-img">
                            <img src="{{asset(url('/').$service->image)}}" class="img-fluid" alt="service-img">
                        </div>
                        <div class="pt-2 pt-md-4">
                            {!! $service->description !!}

                            {{--<div class="mt-3 mt-md-5 px-1 pt-1 pb-15 pt-md-2 px-md-4 bg-grey">
                                <div id="faqAccordion1" class="faq-accordion" data-children=".faq-item">
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem1" aria-expanded="true"><span>1.</span>Why do I need a Filling?</a>
                                        <div id="faqItem1" class="collapse show faq-item-content" role="tabpanel">
                                            <div>
                                                <p>If the cavity isn’t repaired, this cavity will continue to expand—eventually entering into your nerve canal. This can be excruciatingly painful. However, it can also lead to dire problems such as abscess or infection. Replacing old fillings or fixing chipped teeth can also be required. The most important reason to fix your cavity early on is to avoid a painful and costly root canal.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem2" aria-expanded="false" class="collapsed"><span>2.</span>Composite Filling</a>
                                        <div id="faqItem2" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>Doloremque nihil sed ratione ipsa molestiae maxime necessitatibus dolorem in, quasi delectus minima tempora! Tempora quo beatae, id temporibus est sint veritatis suscipit ullam ipsa facilis, sunt dignissimos, perferendis placeat, reiciendis quos ad officia mollitia velit explicabo? Illum nobis minus, doloremque tempore animi tenetur, harum sint quas voluptatum neque tempora dolorum laborum nisi suscipit vel nesciunt, fuga eos iusto maiores corrupti quaerat, deserunt modi culpa totam? Iure voluptates esse, laborum quos similique accusamus neque corporis reiciendis saepe.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="faq-item">
                                        <a data-toggle="collapse" data-parent="#faqAccordion1" href="#faqItem3" aria-expanded="false" class="collapsed"><span>3.</span>How do I know if my teeth are healthy?</a>
                                        <div id="faqItem3" class="collapse faq-item-content" role="tabpanel">
                                            <div>
                                                <p>Nulla, ab quis perferendis tempore natus soluta, saepe, ullam ducimus at dignissimos nihil maiores! Perspiciatis pariatur itaque id sunt perferendis veritatis, adipisci quam voluptatum facilis. Similique saepe aspernatur cumque esse.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
    </div>
@endsection

<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script>
        $(document).ready(function () {
            $(".nav-item li a.active").parent().parent().parent().addClass("show");
            });
    </script>
@endsection
<!-- END: Page JS-->

