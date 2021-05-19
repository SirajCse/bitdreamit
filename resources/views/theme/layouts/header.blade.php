<header class="header-light transparent scroll-light">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between">
                    <div class="align-self-center header-col-left">
                        <!-- logo begin -->
                        <!-- logo begin -->
                        <div id="logo">
                            <a href="{{route('home')}}">
                                <img alt="" src="{{asset('theme/images/logo-1.png')}}" />
                            </a>
                        </div>
                        <!-- logo close -->
                        <!-- logo close -->
                    </div>
                    <div class="align-self-center ml-auto header-col-mid">
                        <!-- mainmenu begin -->
                        <ul id="mainmenu">
                            <li>
                                <a href="{{route('home')}}">Home</a>
                            </li>
                            <li><a href="{{route('about.us')}}">About Us</a></li>
                            <li>
                                <a href="#">Company</a>
                                <ul>
                                    <li><a href="{{route('our.team')}}">Our Team</a></li>
                                    <li><a href="{{route('our.history')}}">Our History</a></li>
                                    <li><a href="{{route('faq')}}">FAQs</a></li>
                                    <li><a href="{{route('careers')}}">Careers</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Services</a>
                                <ul>
                                    <li><a href="{{route('feature')}}">All Services</a></li>
                                    <li><a href="{{route('service.image')}}">Services Images</a></li>
                                    <li><a href="{{route('pricing.plans')}}">Pricing Plans</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{route('news')}}">News</a>
                            </li>
                            <li>
                                <a href="{{route('intro')}}">Intro</a>
                            </li>

                            <li>
                                <a href="{{route('gallery')}}">Gallery</a>
                            </li>
                            <li>
                                <a href="{{route('contact.us')}}">Contact Us</a>
                                <ul>
                                    <li><a href="{{route('contact.us')}}">Contact Us</a></li>
                                    {{--<li><a href="{{route('progress.bar')}}">Progress</a></li>
                                    <li><a href="{{route('tabs')}}">Tabs</a></li>--}}
                                    <li><a href="{{route('timeline')}}">Timeline</a></li>
                                    {{--<li><a href="{{route('counters')}}">Counters</a></li>--}}
                                </ul>
                        </ul>
                    </div>

                    <div class="align-self-center ml-auto header-col-right">
                        <span id="menu-btn"></span>
                    </div>

                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header close -->
