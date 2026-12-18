@extends('theme.layouts.layoutMaster')
{{-- page title --}}
@section('title','Careers')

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
        <section id="subheader" data-bgimage="url({{asset('theme/images/background/5.png')}} bottom"
                 style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>Careers</h1>
                                    <p style="display:none">Awsome Page Teaser Here</p>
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
                                        <img src="{{asset('theme/images/misc/avatar-1.png')}}" alt="">
                                    </div>
                                    <div class="c2">
                                        <h4>Jr. Software Engineer</h4>
                                        <p>•Full Stack
                                            •Freshers
                                            •Office Hours 10:00 am till 7:00 pm
                                            •Weekly holiday: Friday
                                            •Status: Start-Up
                                            •Prayer and Launch Time Break 1 Hour
                                        </p>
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
                                                    <li>Must attractive to learn any language like C, Java, PHP basic,
                                                    </li>
                                                    <li>Problem-solving and analytical skills with the ability to
                                                        effectively conduct root cause analysis.
                                                    </li>
                                                    <li>Programming/ Software Engineering and database programming like
                                                        MySQL
                                                    </li>
                                                    <li>Develop, maintain & architect web applications.
                                                    </li>
                                                    <li>Integration of user-facing elements developed by front-end
                                                        developers (react) with server-side logic.
                                                    </li>
                                                    <li>Must have working/coding experience in at least two different
                                                        PHP framework (e.g. PHP Laravel , CodeIgniter, CakePhp, YII
                                                        framework) & JavaScript, jQuery
                                                    </li>
                                                    <li>Must have ability to Android or iOS Mobile base App.
                                                    </li>
                                                    <li>RESTful web services development experience.
                                                    </li>
                                                    <li>Working knowledge of code versioning tools (e.g. Git).
                                                    </li>
                                                    <li>Experience in Agile/Scrum or working in a highly dynamic and
                                                        changing environment.
                                                    </li>
                                                    <li>Understanding of automated Unit, Integration, and other testing
                                                        techniques.
                                                    </li>
                                                    <li>Worked in API Integration like Facebook, Google, SMS and Payment
                                                        Gateway.
                                                    </li>
                                                    <li>Prepare and design solutions.
                                                    </li>
                                                    <li>Develop and modify databases, business logic and front/backend
                                                        solutions.
                                                    </li>
                                                    <li>Develop existing programs by analyzing and identifying areas for
                                                        modification.
                                                    </li>
                                                    <li>Develop and update technical documentation.
                                                    </li>
                                                    <li>Need to collaborate with team members having to help & sharing
                                                        mind.
                                                    </li>
                                                    <li>Need to be enthusiastic & creative about Projects/Tasks
                                                    </li>
                                                    <li>Web Development.
                                                    </li>
                                                    <li>Be a team player.
                                                    </li>
                                                    <li>Must have good problem-solving ability.
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="box-custom">
                                                <h4>What We Offer</h4>
                                                <ul class="list s1">
                                                    <li>Office Hours 10:00 am till 7:00 pm
                                                    </li>
                                                    <li>Weekly holiday: Friday
                                                    </li>
                                                    <li>Status: Start-Up
                                                    </li>
                                                    <li>Prayer and Launch Time Break 1 Hour
                                                    </li>
                                                    <li>Work at office
                                                    </li>
                                                    <li>Bachelor of Science (BSc) in Computer Science Engineering
                                                    </li>
                                                    <li>Student more than 4th semester is also encouraged to apply
                                                        (Bachelor of Science (BSc) in Computer Science Engineering)
                                                    </li>
                                                    <li>Any Year Experience
                                                    </li>
                                                    <li>Freshers are also encouraged to apply.
                                                    </li>
                                                    <li>Rangpur (Dhap)
                                                    </li>
                                                    <li>Compensation & Other Benefits
                                                    </li>
                                                    <li>Performance bonus
                                                    </li>
                                                    <li>Weekly 1 holiday
                                                    </li>
                                                    <li>Salary Review: Yearly

                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="spacer-single"></div>

                                        <div class="col-md-12">
                                            <p>Interested Persons needs to send an email to hr@bitdreamit.com with the</p>
                                            <p>
                                                Subject: "Applied for Jr. Software Engineer " with Cover Letter and attachment with live project demos.
                                            </p>
                                            <a href="" class="btn btn-custom">Email Us</a>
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
                        <a href="{{route('home')}}" class="btn-custom capsule med">Let's do it!</a>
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
