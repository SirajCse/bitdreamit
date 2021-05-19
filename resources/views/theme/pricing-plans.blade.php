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
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}} bottom" style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;" style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>Pricing Plan</h1>
                                    <p>We are helpful with your client's</p>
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
        @foreach($all_price_plan as $price_plan)
            @php
                $price_plan_title = json_decode($price_plan->title);
                $price_plan_price = json_decode($price_plan->price);
                $price_plan_note = json_decode($price_plan->note);
                $price_plan_info = json_decode($price_plan->info);

           // dd($price_plan_info);
            @endphp
        <section class="no-top" data-bgimage="url({{asset('theme/images/background/6.png')}}) top" {{--data-bgimage="url({{asset('theme/images/background/6.png')}} top"--}}>
            <div class="container " id="hosting-service">{{--{{Str::slug('$price_plan->service_title', '-')}}--}}
                <div class="row">
                    @if ($loop->first)
                        <div class="col text-center">
                            <div class="switch-set">
                                <div>Monthly</div>
                                <div>
                                    <input id="sw-1" class="switch" type="checkbox" /></div>
                                <div>Yearly</div>
                                <div class="spacer-20"></div>
                            </div>
                        </div>
                    @endif

                        <div class="col-md-12 ">
                                <div class="col-md-12 text-center">
                                    <h3>{{$price_plan->service_title}}</h3>
                                </div>
                                <div class="clearfix"></div>
                        </div>


                </div>
                <div class="item pricing">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="pricing-s1 mb30">
                                    <div class="top">
                                        <h2>{{$price_plan_title->basic_title}}</h2>
                                        <p class="plan-tagline">{{$price_plan_note->basic_note}}</p>
                                    </div>
                                    <div class="mid text-light bg-color">
                                        <p class="price">
                                            <span class="currency">$</span>
                                            <span class="m opt-1">{{$price_plan_price->basic_monthly}}</span>
                                            <span class="y opt-2">{{$price_plan_price->basic_yearly}}</span>
                                            <span class="month opt-3">p/mo</span>
                                            <span class="year opt-4">p/y</span>
                                        </p>
                                    </div>

                                    <div class="bottom">

                                        <ul>
                                            @foreach($price_plan_info as $plan_info)
                                            <li>
                                                <i class="fa @if(is_null($plan_info->basic_info)) fa-close @else fa-check @endif"></i>
                                                @if (isset($plan_info->basic_info))
                                                    {{$plan_info->basic_info}}
                                                @elseif (isset($plan_info->premium_info))
                                                    {{$plan_info->premium_info}}
                                                @else
                                                    {{$plan_info->business_info}}
                                                @endif
                                            </li>
                                            @endforeach
                                            {{--<li><i class="fa fa-close"></i>1 Website</li>--}}
                                        </ul>
                                    </div>

                                   {{-- <div class="action">
                                        <a href="" class="btn-custom">Sign Up Now</a>
                                    </div>--}}
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="pricing-s1 mb30">
                                    <div class="top">
                                        <h2>{{$price_plan_title->premium_title}}</h2>
                                        <p class="plan-tagline">{{$price_plan_note->premium_note}}</p>
                                    </div>
                                    <div class="mid text-light bg-color-2">
                                        <p class="price">
                                            <span class="currency">$</span>
                                            <span class="m opt-1">{{$price_plan_price->premium_monthly}}</span>
                                            <span class="y opt-2">{{$price_plan_price->premium_yearly}}</span>
                                            <span class="month opt-3">p/mo</span>
                                            <span class="year opt-4">p/y</span>
                                        </p>
                                    </div>
                                    <div class="bottom">
                                        <ul>
                                            @foreach($price_plan_info as $plan_info)
                                                <li>
                                                    <i class="fa @if(is_null($plan_info->premium_info)) fa-close @else fa-check @endif"></i>
                                                    @if (isset($plan_info->premium_info))
                                                        {{$plan_info->premium_info}}
                                                    @else
                                                        {{$plan_info->business_info}}
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    {{--<div class="action">
                                        <a href="" class="btn-custom">Sign Up Now</a>
                                    </div>--}}
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="pricing-s1 mb30">
                                    <div class="top">
                                        <h2>{{$price_plan_title->business_title}}</h2>
                                        <p class="plan-tagline">{{$price_plan_note->business_note}}</p>
                                    </div>
                                    <div class="mid text-light bg-color-3">
                                        <p class="price">
                                            <span class="currency">$</span>
                                            <span class="m opt-1">{{$price_plan_price->business_monthly}}</span>
                                            <span class="y opt-2">{{$price_plan_price->business_yearly}}</span>
                                            <span class="month opt-3">p/mo</span>
                                            <span class="year opt-4">p/y</span>
                                        </p>
                                    </div>
                                    <div class="bottom">
                                        <ul>
                                            @foreach($price_plan_info as $plan_info)
                                                <li><i class="fa fa-check"></i>{{$plan_info->business_info}}</li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    {{--<div class="action">
                                        <a href="" class="btn-custom">Sign Up Now</a>
                                    </div>--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->
        @endforeach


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
