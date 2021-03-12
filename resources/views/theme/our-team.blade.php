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
                                <div class="col-md-12 text-center">
                                    <h1>Our Team</h1>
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


        <section class="no-top pos-top relative">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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
                                <img src="asset('theme/images/team/5.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Kieran Monaghan</h4>
                            Director of Development
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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
                                <img src="asset('theme/images/team/6.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Daniela Beattie</h4>
                            Director of Client Services
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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
                                <img src="asset('theme/images/team/7.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Nabila Zuniga</h4>
                            Senior Developer
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb30">
                        <div class="f-profile text-center">
                            <div class="fp-wrap f-invert">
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
                                <img src="asset('theme/images/team/8.jpg')}}" class="fp-image img-fluid" alt="">
                            </div>

                            <h4>Malaki Webber</h4>
                            Senior Developer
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
