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
                                    <h1>Careers</h1>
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


        <section class="no-top">
            <div class="container">
                <div class="row">
                    <div class="col-md-10 offset-md-1">

                        <div class="expand-list">

                            <div class="expand-custom">
                                <div class="ec-header">
                                    <div class="c1">
                                        <img src="{{asset('theme/images/misc/avatar-1.png" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Project Manager</h4>
                                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                                    </div>
                                    <div class="c3">
                                        <span class="toggle"></span>
                                    </div>
                                </div>



                                <div class="details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>Requirements</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <a href="#" class="btn btn-custom">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="expand-custom">
                                <div class="ec-header">
                                    <div class="c1">
                                        <img src="{{asset('theme/images/misc/avatar-1.png" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Front-end Developer</h4>
                                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                                    </div>
                                    <div class="c3">
                                        <span class="toggle"></span>
                                    </div>
                                </div>



                                <div class="details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>Requirements</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <a href="#" class="btn btn-custom">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="expand-custom">
                                <div class="ec-header">
                                    <div class="c1">
                                        <img src="{{asset('theme/images/misc/avatar-1.png" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Web Designer</h4>
                                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                                    </div>
                                    <div class="c3">
                                        <span class="toggle"></span>
                                    </div>
                                </div>



                                <div class="details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>Requirements</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <a href="#" class="btn btn-custom">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="expand-custom">
                                <div class="ec-header">
                                    <div class="c1">
                                        <img src="{{asset('theme/images/misc/avatar-1.png" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Copywritter</h4>
                                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                                    </div>
                                    <div class="c3">
                                        <span class="toggle"></span>
                                    </div>
                                </div>



                                <div class="details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>Requirements</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <a href="#" class="btn btn-custom">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="expand-custom">
                                <div class="ec-header">
                                    <div class="c1">
                                        <img src="{{asset('theme/images/misc/avatar-1.png" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Illustrator</h4>
                                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                                    </div>
                                    <div class="c3">
                                        <span class="toggle"></span>
                                    </div>
                                </div>



                                <div class="details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>Requirements</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <a href="#" class="btn btn-custom">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="expand-custom">
                                <div class="ec-header">
                                    <div class="c1">
                                        <img src="{{asset('theme/images/misc/avatar-1.png" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Team Support</h4>
                                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi.</p>
                                    </div>
                                    <div class="c3">
                                        <span class="toggle"></span>
                                    </div>
                                </div>



                                <div class="details">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>Requirements</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur elit</li>
                                                    <li>Lorem ipsum dolor sit amet, consectetur </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <a href="#" class="btn btn-custom">Apply Now</a>
                                        </div>
                                    </div>
                                </div>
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
