<!--footer-->
<div class="footer">
    <div class="container">
        <div class="row py-1 py-md-2 px-lg-0">
            <div class="col-lg-4 footer-col1">
                <div class="row flex-column flex-md-row flex-lg-column">
                    <div class="col-md col-lg-auto">
                        <div class="footer-logo">
                            <img src="{{get_static_option('footer_logo_image')}}" alt="Footer Logo" height="51px" width="355px" class="img-fluid">
                        </div>
                        <div class="mt-2 mt-lg-0"></div>
                        <div class="footer-social d-none d-md-block d-lg-none">
                            <a href="{{get_static_option('social_contact_facebook')}}" target="blank" class="hovicon">
                                <i class="icon-facebook-logo"></i></a>
                            <a href="{{get_static_option('social_contact_twitter')}}" target="blank" class="hovicon"><i
                                    class="icon-twitter-logo"></i></a>
                            <a href="{{get_static_option('social_contact_google_plus')}}" target="blank" class="hovicon"><i
                                    class="icon-google-logo"></i></a>
                            <a href="{{get_static_option('social_contact_instagram')}}" target="blank" class="hovicon"><i
                                    class="icon-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md">
                        <div class="footer-text mt-1 mt-lg-2">
                            {!! get_static_option('footer_about_information') !!}
                        </div>
                        <div class="footer-social d-md-none d-lg-block">
                            <a href="https://www.facebook.com/" target="blank" class="hovicon"><i
                                    class="icon-facebook-logo"></i></a>
                            <a href="https://www.twitter.com/" target="blank" class="hovicon"><i
                                    class="icon-twitter-logo"></i></a>
                            <a href="https://plus.google.com/" target="blank" class="hovicon"><i
                                    class="icon-google-logo"></i></a>
                            <a href="https://www.instagram.com/" target="blank" class="hovicon"><i
                                    class="icon-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <h3>Blog Posts</h3>
                <div class="h-decor"></div>
                @foreach ($all_recent_post as $item)
                    <div class="footer-post d-flex">
                        <div class="footer-post-photo">
                            <img src="{{asset($item->thumb())}}" alt="" class="img-fluid"></div>
                        <div class="footer-post-text">
                            <div class="footer-post-title"><a href="#">{{ Str::limit($item->title, 50, '...') }}</a></div>
                            <p>{{$item->created_at->diffForHumans()}}</p>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="col-sm-6 col-lg-4">
                <h3>Our Contacts</h3>
                <div class="h-decor"></div>
                <ul class="icn-list">
                    <li><i class="icon-placeholder2"></i>{{get_static_option('contact_address')}}
                        <br>
                        <a href="{{route('contact')}}" class="btn btn-xs btn-gradient"><i
                                class="icon-placeholder2"></i><span>Get directions on the map</span><i
                                class="icon-right-arrow"></i></a>
                    </li>
                    <li>
                        <i class="icon-telephone"></i>
                        <b>
                            <span class="phone">
                                <span class="text-nowrap">{{get_static_option('contact_phone')}}</span>
                            </span>
                        </b>
                    </li>
                    <li>
                        <i class="icon-smartphone"></i>
                        <b>
                            <span class="phone">
                                <span class="text-nowrap">{{get_static_option('contact_mobile_1')}}</span>,
                                <span class="text-nowrap">{{get_static_option('contact_mobile_2')}}</span>
                            </span>
                        </b>
                        <br>(24/7 General inquiry)
                    </li>
                    <li><i class="icon-black-envelope"></i><a href="mailto:{{get_static_option('contact_email')}}">{{get_static_option('contact_email')}}</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row text-center text-md-left">
                <div class="col-sm">Copyright © 2008-{{date("Y")}}{{--@php date("Y") @endphp--}} <a href="#">HTNCR</a><span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span>
                    <a href="#">Privacy Policy</a></div>
                <div class="col-sm-auto ml-auto"><span class="d-none d-sm-inline">For emergency cases&nbsp;&nbsp;&nbsp;</span><i
                        class="icon-telephone"></i>&nbsp;&nbsp;<b>{{get_static_option('contact_mobile_1')}}</b></div>
            </div>
        </div>
    </div>
</div>
<!--//footer-->
<div class="backToTop js-backToTop">
    <i class="icon icon-up-arrow"></i>
</div>
