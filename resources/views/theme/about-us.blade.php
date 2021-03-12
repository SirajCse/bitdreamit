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
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}} bottom">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col text-center">
                                    <div class="spacer-single"></div>
                                    <h1>About Us</h1>
                                    <p>Awsome Page Teaser Here</p>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->


        <section class="no-top" data-bgimage="url({{asset('theme/images/background/6.png')}} center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-5 ">
                        <img src="asset('theme/images/misc/1.png" class="img-fluid" alt="">
                    </div>
                    <div class="col-md-6 offset-md-1">
                        <h3>What makes us different?</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                    </div>
                </div>

                <div class="spacer-double"></div>

                <div class="row">
                    <div class="col-md-12 text-center">
                        <h3>Team Of Awesome</h3>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb-md-30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap gray">
                                <div class="fpw-overlay">
                                    <div class="fpwo-wrap">
                                        <div class="fpwow-icons">
                                            <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-google-plus fa-lg"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="fpw-overlay-btm"></div>
                                <img src="asset('theme/images/team/1.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Fynley Wilkinson</h4>
                            Chief Creative Officer
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb-md-30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap gray">
                                <div class="fpw-overlay">
                                    <div class="fpwo-wrap">
                                        <div class="fpwow-icons">
                                            <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-google-plus fa-lg"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="fpw-overlay-btm"></div>
                                <img src="asset('theme/images/team/2.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Myra Welsh</h4>
                            Chief Technology Officer
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb-md-30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap gray">
                                <div class="fpw-overlay">
                                    <div class="fpwo-wrap">
                                        <div class="fpwow-icons">
                                            <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-google-plus fa-lg"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="fpw-overlay-btm"></div>
                                <img src="asset('theme/images/team/3.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Aysha Shepard</h4>
                            Chief Executive Officer
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb-md-30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap gray">
                                <div class="fpw-overlay">
                                    <div class="fpwo-wrap">
                                        <div class="fpwow-icons">
                                            <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                            <a href="#"><i class="fa fa-google-plus fa-lg"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="fpw-overlay-btm"></div>
                                <img src="asset('theme/images/team/4.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Robyn Peel</h4>
                            Director of Finance
                        </div>
                    </div>


                </div>

                <div class="spacer-double"></div>

                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h3>What makes us different?</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                    </div>

                    <div class="col-md-5  offset-md-1">
                        <img src="asset('theme/images/misc/5.png" class="img-fluid" alt="">
                    </div>
                </div>

                <div class="spacer-double"></div>

                <div class="padding40 round" data-bgcolor="#f5f5f5">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <h4 class="no-bottom">Our Clients</h4>
                        </div>
                        <div class="col-md-10">
                            <div id="owl-logo" class="logo-carousel owl-carousel owl-theme">
                                <img src="asset('theme/images/logo-clients/1.png" class="img-fluid" alt="">
                                <img src="asset('theme/images/logo-clients/2.png" class="img-fluid" alt="">
                                <img src="{{asset('theme/images/logo-clients/3.png" class="img-fluid" alt="">
                                <img src="{{asset('theme/images/logo-clients/4.png" class="img-fluid" alt="">
                                <img src="{{asset('theme/images/logo-clients/5.png" class="img-fluid" alt="">
                                <img src="{{asset('theme/images/logo-clients/6.png" class="img-fluid" alt="">
                                <img src="{{asset('theme/images/logo-clients/7.png" class="img-fluid" alt="">
                                <img src="{{asset('theme/images/logo-clients/8.png" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>

        <section class="pt60 pb60 bg-color-2 text-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8 mb-sm-30 text-lg-left text-sm-center">
                        <h3 class="no-bottom">Awesomeness begin here. Are you ready?</h3>
                    </div>

                    <div class="col-md-4 text-lg-right text-sm-center">
                        <a href="#" class="btn-custom capsule med">Let's do it!</a>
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
