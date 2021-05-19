<footer class="footer-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="widget">
                    <a href="{{route('home')}}">
                        <img alt="" class="logo" src="{{get_static_option('footer_logo_image')}}">
                    </a>
                    <div class="spacer-20"></div>
                    {!! get_static_option('footer_about_information') !!}
                </div>
            </div>


            <div class="col-lg-2">
                <div class="widget ">
                    <h5>Help & Support</h5>
                    <ul>
                        <li><a href="{{route('about.us')}}">About Us</a></li>
                        <li><a href="{{route('contact.us')}}">Contact Us</a></li>
                        <li><a href="{{route('our.team')}}">Our Team</a></li>
                        <li><a href="{{route('faq')}}">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>


            <div class="col-lg-2">
                <div class="widget align-content-center">
                    <h5>Pricing & features</h5>
                    <ul>
                        <li><a href="{{route('our.history')}}">Our History</a></li>
                        <li><a href="{{route('news')}}">News</a></li>
                        <li><a href="{{route('gallery')}}">Gallery</a></li>
                        <li><a href="{{route('feature')}}">Feature</a></li>
                    </ul>
                </div>
            </div>


            <div class="col-lg-4">
                <div class="widget">
                    <h5>Newsletter</h5>

                    <p>Signup for our newsletter to get the latest news, updates and special offers in your inbox.</p>
                    <form action="blank.php" class="row" id="form_subscribe" method="post" name="form_subscribe">
                        <div class="col text-center">
                            <input class="form-control" id="name_1" name="name_1" placeholder="enter your email" type="text" /> <a href="#" id="btn-submit"><i class="arrow_right"></i></a>
                            <div class="clearfix"></div>
                        </div>
                    </form>
                    <div class="spacer-10"></div>
                    <small>Your email is safe with us. We don't spam.</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 sm-text-center mb-sm-30">
                <div class="mt10">&copy; Copyright {{date('Y')."-".(date('Y')+1)}}  Bit Dream IT. All Rights Reserved</div>
            </div>

            <div class="col-md-6 text-md-right text-sm-left">
                <div class="social-icons">
                    <a href="{{get_static_option('social_contact_facebook')}}"><i class="fa fa-facebook fa-lg"></i></a>
                    <a href="{{get_static_option('social_contact_twitter')}}"><i class="fa fa-twitter fa-lg"></i></a>
                    <a href="{{get_static_option('social_contact_linkedin')}}"><i class="fa fa-linkedin fa-lg"></i></a>
                    <a href="{{get_static_option('social_contact_google_plus')}}"><i class="fa fa-google-plus fa-lg"></i></a>
                    <a href="{{get_static_option('social_contact_instagram')}}"><i class="fa fa-instagram fa-lg"></i></a>

                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer close -->
