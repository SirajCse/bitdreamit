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

        <section data-bgimage="url({{asset('theme/images/background/header.png')}}) bottom" class="full-height vertical-center">
            <div class="container">
                <div class="row align-items-center box">
                    <div class="col-lg-5 wow animate__zoomIn" data-wow-delay=".5s">
                        <h4>{{$header_data->title}}</h4>
                        <div class="spacer-10"></div>
                        <div class="typed-strings">
                            @foreach ($header_data->subtitle as $subtitle)
                            <p class="h1">{{$subtitle->value}}</p>
                            @endforeach
                            {{--<p class="h1">Fulfill your demand that your <span class="id-color">business</span> need</p>--}}
                        </div>
                        <div class="typed typed-h1" ></div>
                        <p class="lead">{{$header_data->description}}</p>
                        <div class="spacer-20"></div>
                        <a class="btn-custom" href="{{route('news')}}">All News</a>
                        <div class="mb-sm-30"></div>
                    </div>

                    <div class="col-lg-6 offset-lg-1 wow animate__zoomIn" data-wow-delay=".5s">
                        <div id="owl-header-image" class="owl-carousel">
                            @foreach(explode(',',$header_data->image) as $image)
                                @if (strlen($image)>10)
                                    <img src="{{url('/').$image}}" class="img-fluid" alt=""/>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

       {{-- Creative--}}
        @if(get_static_option('home_creative_section')=='on')
        <section id="section-text">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-sm-30 text-center wow animate__zoomIn" data-wow-delay="0s">
                        <div class="de-images">
                            @foreach(explode(',',$creative_data->sub_image) as $image)
                                @if ($image!='')
                                    <img class="di-small-{{$loop->index}}" src="{{url('/').$image}}" alt=""/>
                                @endif
                            @endforeach
                            <img class="img-fluid" src="{{$creative_data->main_image}}" alt=""/>
                        </div>
                    </div>

                    <div class="col-lg-5 offset-md-1 wow fadeInLeft" data-wow-delay="0s">
                        <h2>{{$creative_data->title}}</h2>
                        <p class="lead text-justify">
                            {{$creative_data->description}}
                        </p>
                        <div class="spacer-half"></div>
                        <a class="btn-border light" href="{{$creative_data->link}}">{{$creative_data->btn}}</a>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Services--}}
        @if(get_static_option('home_services_section')=='on')
        <section id="section-highlight" data-bgimage="url({{asset('theme/images/background/2.png')}}) top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="text-center">
                            <h2><span class="uptitle id-color">{{$services_data->title}}</span>{{$services_data->subtitle}}</h2>
                            <p class="lead">{{$services_data->description}}</p>
                            <div class="spacer-20"></div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div id="owl-features-home" class="owl-carousel owl-theme box">
                        @foreach($feature_service as $service)
                        <!-- feature box begin -->
                        <div class="mb40 wow fadeInUp" data-wow-delay="{{($loop->index)*(0.25)}}s">
                            <div class="feature-box f-boxed style-3">
                                <i class="bg-color i-circle {{$service->icon}}"></i>
                                <div class="text">
                                    <a href={{route('service.single',$service->slug)}}>
                                        <h4>{{$service->title}}</h4>
                                    </a>
                                    {{$service->excerpt}}
                                </div>
                                <i class="wm {{$service->icon}}"></i>
                            </div>
                        </div>
                        <!-- feature box close -->
                        @endforeach
                    </div>
                    <div class="col-md-12 text-center">
                        <a class="btn-custom" href="{{$services_data->link}}">{{$services_data->btn}}</a>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Data security--}}
        @if(get_static_option('home_data_security_section')=='on')
        <section id="section-banner" class="no-top" data-bgimage="url({{asset('theme/images/background/4.png')}}) top">
            <div class="container">
                <div class="row align-items-center">

                    {{--//slider--}}
                    <div id="owl-news-home" class="owl-carousel owl-theme box">
                        @foreach($feature_news as $news)
                            @if ($loop->index%2==0)
                                <div class="row align-items-center">
                                    <div class="col-lg-6 d-none d-lg-block d-xl-block text-center wow fadeInRight" data-wow-delay="{{($loop->index)*(0.25)}}s">
                                        <img class="relative img-fluid" src="{{asset(url('/').$news->image)}}" alt=""/>
                                    </div>
                                    <div class="col-lg-5 offset-md-1 wow fadeInLeft" data-wow-delay="{{($loop->index)*(0.25)}}s">
                                        <h2>
                                            {{$news->title}}
                                        </h2>
                                        <p>
                                            {{$news->excerpt}}
                                        </p>
                                        <div class="spacer-half"></div>
                                        <a class="btn-custom" href="{{route('news.single',$news->slug)}}">Get Started</a>
                                    </div>
                                </div>
                            @else
                                <div class="row align-items-center">

                                    <div class="col-lg-5 offset-md-1 wow fadeInLeft" data-wow-delay="{{($loop->index)*(0.25)}}s">
                                        <h2>
                                            {{$news->title}}
                                        </h2>
                                        <p>
                                            {{$news->excerpt}}
                                        </p>
                                        <div class="spacer-half"></div>
                                        <a class="btn-custom" href="{{route('news.single',$news->slug)}}">Get Started</a>
                                    </div>
                                    <div class="col-lg-6 d-none d-lg-block d-xl-block text-center wow fadeInRight" data-wow-delay="{{($loop->index)*(0.25)}}s">
                                        <img class="relative img-fluid" src="{{asset(url('/').$news->image)}}" alt=""/>
                                    </div>

                                </div>
                            @endif

                        @endforeach
                    </div>

                    <div class="spacer-double"></div>

                    <div class="padding40 round col-md-12 wow fadeInUp" data-wow-delay="0s" data-bgcolor="#f5f5f5">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <h4 class="no-bottom">Our Clients</h4>
                            </div>
                            <div class="col-md-10">
                                <div id="owl-logo" class="logo-carousel owl-carousel owl-theme">
                                    @foreach(explode(',',$client_data->image) as $image)
                                        @if (strlen($image)>10)
                                            <img src="{{url('/').$image}}" class="img-fluid" alt=""/>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        @endif

        {{-- Testimonial--}}
        @if(get_static_option('home_testimonial_section')=='on')
        <section id="section-testimonial" data-bgimage="url({{asset('theme/images/background/2.png')}})  top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <h2><span class="uptitle id-color">Testimonial</span>What They Says</h2>
                            <div class="spacer-20"></div>
                        </div>
                        <div class="owl-carousel owl-theme wow fadeInUp" id="testimonial-carousel">
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>Great support, like i have never seen before. Thanks to the support team,
                                            they are very helpfull. This company provide customers great solution, that
                                            makes them best.</p>
                                        <div class="de_testi_by">
                                            <img alt="" class="rounded-circle" src="{{asset('theme/images/people/3.jpg')}}"/>
                                            <span>Anower Hossin,CEO HTNCR</span>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>They are helpful to us. We can contact them any time that makes us assume business plate farm. Thanks all to BDIT.</p>
                                        <div class="de_testi_by">
                                            <img alt="" class="rounded-circle" src="{{asset('theme/images/people/1.jpg')}}"/>
                                            <span>Lokman Hossin,CEO Typre Express BD</span>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>BDIT support US great, like i have never seen before. Thanks to the support team,
                                            they are very helpfull. This company provide customers great solution, that
                                            makes them best.</p>
                                        <div class="de_testi_by"><img alt="" class="rounded-circle"
                                                                      src="{{asset('theme/images/people/3.jpg')}}"/>
                                            <span>Kabir Uddin,Founder member ASCR</span></div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>Very Helpful, mind-blowing work. Thanks to the support team,
                                            they are very cooperative with us. This company provide customers great solution, that makes them best.</p>
                                        <div class="de_testi_by">
                                            <img alt="" class="rounded-circle" src="{{asset('theme/images/people/4.jpg')}}"/>
                                            <span>Nakibuzzaman,Founder of BMSCH</span>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>   <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>Great support, like i have never seen before. Thanks to the support team,
                                            they are very helpfull. This company provide customers great solution, that
                                            makes them best.</p>
                                        <div class="de_testi_by">
                                            <img alt="" class="rounded-circle" src="{{asset('theme/images/people/3.jpg')}}"/>
                                            <span>Anower Hossin,CEO HTNCR</span>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>They are helpful to us. We can contact them any time that makes us assume business plate farm. Thanks all to BDIT.</p>
                                        <div class="de_testi_by">
                                            <img alt="" class="rounded-circle" src="{{asset('theme/images/people/1.jpg')}}"/>
                                            <span>Lokman Hossin,CEO Typre Express BD</span>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>BDIT support US great, like i have never seen before. Thanks to the support team,
                                            they are very helpfull. This company provide customers great solution, that
                                            makes them best.</p>
                                        <div class="de_testi_by"><img alt="" class="rounded-circle"
                                                                      src="{{asset('theme/images/people/3.jpg')}}"/>
                                            <span>Kabir Uddin,Founder member ASCR</span></div>
                                    </blockquote>
                                </div>
                            </div>
                            <div class="item change-testimonial">
                                <div class="de_testi opt-2">
                                    <blockquote>
                                        <p>Very Helpful, mind-blowing work. Thanks to the support team,
                                            they are very cooperative with us. This company provide customers great solution, that makes them best.</p>
                                        <div class="de_testi_by">
                                            <img alt="" class="rounded-circle" src="{{asset('theme/images/people/4.jpg')}}"/>
                                            <span>Nakibuzzaman,Founder of BMSCH</span>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Counter--}}
        @if(get_static_option('home_counter_section')=='on')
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
        @endif
    </div>
@endsection



@section('page-scripts')
    <!-- BEGIN: Page JS-->
    <script src="{{asset('theme/js/scrollspy.js')}}"></script>
    <script>
        $(function () {
            // jquery typed plugin
            $(".typed").typed({
                stringsElement: $('.typed-strings'),
                typeSpeed: 100,
                backDelay: 1500,
                loop: true,
                contentType: 'html', // or text
                // defaults to false for infinite loop
                loopCount: false,
                callback: function () { null; },
                resetCallback: function () { newTyped(); }
            });
        });

        // Helper function for add element box list in WOW
        WOW.prototype.addBox = function(element) {
            this.boxes.push(element);
        };

        // Init WOW.js and get instance
        var wow = new WOW();
        wow.init();

        // Attach scrollSpy to .wow elements for detect view exit events,
        // then reset elements and add again for animation
        $('.wow').on('scrollSpy:exit', function() {
            $(this).css({
                'visibility': 'hidden',
                'animation-name': 'none'
            }).removeClass('animated');
            wow.addBox(this);
        }).scrollSpy();

    </script>
    <!-- END: Page JS-->
@endsection

