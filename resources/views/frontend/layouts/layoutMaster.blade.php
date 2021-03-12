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
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Hypertension and Research Center, Rangpur</title>
    <link rel="apple-touch-icon" href="{{asset('backend/images/ico/apple-icon-120.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('backend/images/ico/favicon.ico')}}">
    <meta name="description" content="Hypertension and Research Center, Rangpur">
    <meta name="author" content="www.bitdreamit.com">
    <meta name="format-detection" content="telephone=no">
    {{-- Include core + vendor Styles --}}
    @include('frontend.style.styles')
</head>
<!-- END: Head-->
<!-- BEGIN: Body-->
<body class="shop-page">

<!-- BEGIN: Header-->
@include('frontend.header.header')
<!-- END: Header-->

<!-- BEGIN: Content-->
<div class="page-content">
    @yield('content')
</div>
<!-- END: Content-->

<!-- BEGIN: Footer-->
@include('frontend.footer.footer')
<!-- END: Footer-->

@include('frontend.scripts.scripts')
{{--@include('panels.scripts')--}}
</body>
<!-- END: Body-->
</html>
