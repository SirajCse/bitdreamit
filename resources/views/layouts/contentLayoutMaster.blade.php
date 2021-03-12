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
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.

-->
{{-- pageConfigs variable pass to Helper's updatePageConfig function to update page configuration  --}}
@isset($pageConfigs)
    {!! /*Helper::*/updatePageConfig($pageConfigs) !!}
@endisset
@php
    // confiData variable layoutClasses array in Helper.php file.
      //$configData = Helper::applClasses();
      $configData = applClasses();
@endphp

<html class="loading"
      lang="@if(session()->has('locale')){{session()->get('locale')}}@else{{$configData['defaultLanguage']}}@endif"
      data-textdirection="{{$configData['direction'] == 'rtl' ? 'rtl' : 'ltr' }}">
<!-- BEGIN: Head-->

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - HTNCR Admin Panel</title>
    <link rel="apple-touch-icon" href="{{asset('backend/images/ico/apple-icon-120.png')}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('backend/images/ico/favicon.ico')}}">

    {{-- Include core + vendor Styles --}}
    @include('panels.styles')
</head>
<!-- END: Head-->
@if(!empty($configData['mainLayoutType']) && isset($configData['mainLayoutType']))
    @include(($configData['mainLayoutType'] === 'horizontal-menu') ? 'layouts.horizontalLayoutMaster':'layouts.verticalLayoutMaster')
@else
    {{-- if mainLaoutType is empty or not set then its print below line --}}
    <h1>{{'mainLayoutType Option is empty in config custom.php file.'}}</h1>
@endif
<script>
    @if(Session::has('message'))
    $(document).ready(function () {
    var type = "{{ Session::get('alert-type', 'info') }}";
    switch (type) {
        case 'info':
            toastr.info('{{ Session::get('message') }}', '{{ Session::get('header') }}', {
                "showMethod": "slideDown",
                "hideMethod": "slideUp",
                timeOut: 3000,
                "closeButton": true
            });
            break;

        case 'warning':
            toastr.warning('{{ Session::get('message') }}', '{{ Session::get('header') }}', {
                "showMethod": "slideDown",
                "hideMethod": "slideUp",
                timeOut: 3000,
                "closeButton": true
            });
            break;

        case 'success':
            toastr.success('{{ Session::get('message') }}', '{{ Session::get('header') }}', {
                "showMethod": "slideDown",
                "hideMethod": "slideUp",
                timeOut: 3000,
                "closeButton": true
            });
            break;

        case 'error':
            toastr.error('{{ Session::get('message') }}', '{{ Session::get('header') }}', {
                "showMethod": "slideDown",
                "hideMethod": "slideUp",
                timeOut: 3000,
                "closeButton": true
            });
            break;
    }
    });
    @endif
</script>

</html>
