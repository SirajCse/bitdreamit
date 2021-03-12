<header class="header">
    <div class="header-quickLinks js-header-quickLinks d-lg-none">
        <div class="quickLinks-top js-quickLinks-top"></div>
        <div class="js-quickLinks-wrap-m">
        </div>
    </div>
    <div class="header-topline d-none d-lg-flex">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-auto d-flex align-items-center">
                    <div class="header-phone"><i class="icon-smartphone"></i>
                        <a href="tel:{{get_static_option('contact_mobile_1')}}">{{get_static_option('contact_mobile_1')}}</a>
                    </div>

                    <div class="header-phone"><i class="icon-telephone"></i>
                        <a href="tel:{{get_static_option('contact_phone')}}">{{get_static_option('contact_phone')}}</a>
                    </div>
                    <div class="header-info"><i class="icon-placeholder2"></i>{{get_static_option('contact_address')}}
                    </div>
                    <div class="header-info"><i class="icon-black-envelope"></i><a href="mailto:{{get_static_option('contact_email')}}">{{get_static_option('contact_email')}}</a>
                    </div>
                </div>
                <div class="col-auto ml-auto d-flex align-items-center">
						<span class="header-social">
							<a href="{{get_static_option('social_contact_facebook')}}" class="hovicon"><i class="icon-facebook-logo-circle"></i></a>
							<a href="{{get_static_option('social_contact_twitter')}}" class="hovicon"><i class="icon-twitter-logo-circle"></i></a>
							<a href="{{get_static_option('social_contact_google_plus')}}" class="hovicon"><i class="icon-google-plus-circle"></i></a>
							<a href="{{get_static_option('social_contact_instagram')}}" class="hovicon"><i class="icon-instagram"></i></a>
						</span>
                </div>
            </div>
        </div>
    </div>
    <div class="header-content">
        <div class="container">
            <div class="row align-items-lg-center">
                <button class="navbar-toggler collapsed" data-toggle="collapse" data-target="#navbarNavDropdown">
                    <span class="icon-menu"></span>
                </button>
                <div class="col-lg-auto col-lg-3 d-flex align-items-lg-center">
                    <a href="{{route('home')}}" class="header-logo">
                        <img src="{{get_static_option('header_logo_image')}}" alt="Header Logo" height="51px" width="355px" class="img-fluid"></a>
                </div>
                <div class="col-lg ml-auto header-nav-wrap">
                    <div class="header-nav js-header-nav">
                        <nav class="navbar navbar-expand-lg btco-hover-menu">
                            <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                                <ul class="navbar-nav">
                                    {!! render_menu_by_id($primary_menu) !!}
                                </ul>
                               {{-- <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('about')}}">About Us</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{route('services')}}" class="nav-link dropdown-toggle" data-toggle="dropdown">Services</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{route('services')}}">All Services</a></li>
                                            <li><a class="dropdown-item" href="#">Service Page</a></li>
                                            <li><a class="dropdown-item" href="{{route('prices')}}">Prices</a></li>
                                            <li><a class="dropdown-item" href="{{route('shop.listing')}}">Online Shop</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{route('gallery')}}" class="nav-link dropdown-toggle" data-toggle="dropdown">Smiles
                                            Gallery</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{route('gallery')}}">Creative Gallery</a></li>
                                            <li><a class="dropdown-item" href="{{route('gallery.simple')}}">Simple Gallery</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{route('specialist')}}" class="nav-link dropdown-toggle"
                                           data-toggle="dropdown">Our Specialists</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{route('specialist')}}">All Specialists</a>
                                            </li>
                                            <li><a class="dropdown-item" href="{{route('doctor.page','doctor->slug')}}">Doctor Page</a></li>
                                            <li><a class="dropdown-item" href="{{route('schedule')}}">Schedule Table</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('testimonials')}}">Testimonials</a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a href="{{route('blog')}}" class="nav-link dropdown-toggle"
                                           data-toggle="dropdown">Blog</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{route('blog')}}">Blog Posts</a></li>
                                            <li><a class="dropdown-item" href="{{route('blog.grid')}}">Blog Grid Posts</a></li>
                                            <li><a class="dropdown-item" href="{{route('blog.post.page')}}">Blog Single Post</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('contact')}}">Contacts</a>
                                    </li>
                                </ul>--}}

                            </div>
                        </nav>
                    </div>
                    <div class="header-search">
                        <form action="#" class="form-inline">
                            <i class="icon-search"></i>
                            <input type="text" placeholder="Search">
                            <button type="submit"><i class="icon-search"></i></button>
                        </form>
                    </div>
                   {{-- <div class="header-cart cart-toggler">
                        <a href="#" class="icon icon-cart"></a>
                        <span class="badge">2</span>
                        <div class="header-cart-dropdown">
                            <div class="prd-sm">
                                <div class="prd-sm-img">
                                    <a href="{{route('shop.product')}}"><img src="frontend/images/product/prd-sm-1.jpg"
                                                                     class="img-fluid" alt=""></a>
                                </div>
                                <div class="prd-sm-info">
                                    <h3><a href="{{route('shop.product')}}">Active Wow Teeth Whitening Charcoal Powder</a></h3>
                                    <div class="price">$38.88</div>
                                </div>
                                <div class="prd-sm-delete"><i class="icon-close"></i></div>
                            </div>
                            <div class="prd-sm">
                                <div class="prd-sm-img">
                                    <a href="{{route('shop.product')}}"><img src="frontend/images/product/prd-sm-2.jpg"
                                                                     class="img-fluid" alt=""></a>
                                </div>
                                <div class="prd-sm-info">
                                    <h3><a href="{{route('shop.product')}}">Electric Toothbrush</a></h3>
                                    <div class="price">$39.97</div>
                                </div>
                                <div class="prd-sm-delete"><i class="icon-close"></i></div>
                            </div>
                            <div class="header-cart-total">
                                <div class="float-left">Total:</div>
                                <div class="float-right">$78.85</div>
                            </div>
                            <a href="#" class="btn btn-sm btn-hover-fill"><span>CheckOut</span></a>
                        </div>
                    </div>--}}
                    {{--<div class="header-lang lang-toggler">
                        <a href="#" class="icon icon-globe1"></a>
                        <div class="header-lang-dropdown">
                            <ul>
                                <li><a href="#"><span class="header-lang-flag"><img
                                                src="{{asset('frontend/images/flag/flag_en.png')}}"
                                                alt=""></span><span>English</span></a></li>
                                <li><a href="#"><span class="header-lang-flag"><img
                                                src="{{asset('frontend/images/flag/flag_fr.png')}}" alt=""></span><span>French</span></a>
                                </li>
                            </ul>
                        </div>
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
</header>
