<!DOCTYPE html>
<!--
Template Name: Bit Dream IT Admin Theme Template
Author: :BITDREAMIT
Website: https://www.bitdreamit.com
Contact: admin@bitdreamit.com
Follow: www.twitter.com/bitdreamit
Like: www.facebook.com/bitdreamit
Purchase: https://www.bitdreamit.com
Renew Support: https://www.bitdreamit.com
License: You must have a valid license purchased only from theme (the above link) in order to legally use the theme for your project.
-->

<html lang="@if(session()->has('locale')){{session()->get('locale')}}@else{{'en'}}@endif">
<!-- BEGIN: Head-->
<head>
    <meta charset="utf-8" />
    <title>Bit Dream IT | Welcome to visit BitDreamIT.Com</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Bit Dream IT | Welcome to visit BitDreamIT.Com" name="description" />
    <meta name="keywords" content="App Development, Web Development, Shop Management, VPN reseller distribution, quotation, crm, business, erp, School Management, Existing Software update, Web hosting , erp, accounting software, live chat"/>
    <meta name="description" content="Bit Dream It is a software solution and distributor of software firm. App Development, Web Development, Shop Management, VPN reseller distribution, quotation, crm, business, erp, School Management, Existing Software update, Web hosting , erp, accounting software, live chat."/>
    <meta name="og:title" content="Start Your Business With Bit Dream IT"/>
    <meta name="og:type" content="Bit Dream It is a software solution and distributor of software firm. App Development, Web Development, Shop Management, VPN reseller distribution, quotation, crm, business, erp, School Management, Existing Software update, Web hosting , erp, accounting software, live chat."/>
    <meta name="og:url" content="{{url('/')}}"/>
    <meta name="og:image" content="{{url('/')}}/backend/images/ico/favicon.ico"/>
    <meta name="og:site_name" content="Bit Dream IT"/>
    <meta name="og:description" content="Bit Dream It is a software solution and distributor of software firm. App Development, Web Development, Shop Management, VPN reseller distribution, quotation, crm, business, erp, School Management, Existing Software update, Web hosting , erp, accounting software, live chat."/>
    <meta content="" name="info@bitdreamit.com" />

<!--[if lt IE 9]>
        <script src="{{asset('theme/js/html5shiv.js')}}"></script>
        <![endif]-->

    <!-- CSS Files
================================================== -->
    <link href="{{asset('theme/css/bootstrap.min.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/bootstrap-grid.min.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/bootstrap-reboot.min.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/bootstrap-reboot.min.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/animate.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/owl.carousel.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/owl.theme.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/owl.transitions.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/magnific-popup.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/jquery.countdown.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/style.css')}}" rel="stylesheet"  type="text/css">

    <!-- color scheme -->
    <link href="{{asset('theme/css/colors/scheme-01.css')}}" rel="stylesheet"  type="text/css">
    <link href="{{asset('theme/css/coloring.css')}}" rel="stylesheet"  type="text/css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"  type="text/css">


</head>

<!-- END: Head-->
<!-- BEGIN: Body-->
<body>
<div id="wrapper">

    <!-- header begin -->
    @include('theme.layouts.header')

<!-- content begin -->
    @yield('content')
<!-- content close -->

<!-- footer begin -->
@include('theme.layouts.footer')

    <div id="preloader">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>
</div>
@include('theme.layouts.scripts')
</body>
<!-- END: Body-->
</html>
