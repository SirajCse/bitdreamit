
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
<!-- Google map -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCiFdr5Z0WRIXKUOqoRRvzRQ5SkzhkUVjk"></script>
{{-- style blade file --}}
<link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700" rel="stylesheet">
<!-- Stylesheets -->
<link href="{{asset('frontend/vendor/slick/slick.css')}}" rel="stylesheet">
<link href="{{asset('frontend/vendor/animate/animate.min.css')}}" rel="stylesheet">
<link href="{{asset('frontend/icons/style.css')}}" rel="stylesheet">
<link href="{{asset('frontend/vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.css')}}" rel="stylesheet">
<link href="{{asset('frontend/css/style.css')}}" rel="stylesheet">
<!--Favicon-->
<link rel="shortcut icon" type="image/x-icon" href="{{asset('backend/images/ico/favicon.ico')}}">

    @yield('vendor-styles')
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Page CSS-->
    @yield('page-styles')
    <!-- END: Page CSS-->

