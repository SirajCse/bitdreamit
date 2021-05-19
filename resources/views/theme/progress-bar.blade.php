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
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}} bottom" style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>Progress Bar</h1>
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
        <section class="no-top">
            <div class="container">
                <div class="row">

                    <div class="col-md-4">
                        <div class="skill-bar style-2">
                            <h5>Design</h5>
                            <div class="de-progress">
                                <div class="value"></div>
                                <div class="progress-bar" data-value="80%">
                                </div>
                            </div>
                        </div>

                        <div class="skill-bar style-2">
                            <h5>Branding</h5>
                            <div class="de-progress">
                                <div class="value"></div>
                                <div class="progress-bar" data-value="70%">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="skill-bar style-2">
                            <h5>Marketing</h5>
                            <div class="de-progress">
                                <div class="value"></div>
                                <div class="progress-bar" data-value="70%">
                                </div>
                            </div>
                        </div>

                        <div class="skill-bar style-2">
                            <h5>Development</h5>
                            <div class="de-progress">
                                <div class="value"></div>
                                <div class="progress-bar" data-value="90%">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="skill-bar style-2">
                            <h5>Photography</h5>
                            <div class="de-progress">
                                <div class="value"></div>
                                <div class="progress-bar" data-value="90%">
                                </div>
                            </div>
                        </div>

                        <div class="skill-bar style-2">
                            <h5>SEO</h5>
                            <div class="de-progress">
                                <div class="value"></div>
                                <div class="progress-bar" data-value="75%">
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>
        <!-- section close -->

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
