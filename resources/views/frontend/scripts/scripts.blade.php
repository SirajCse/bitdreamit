<!-- BEGIN: Vendor JS-->
<script src="{{asset('frontend/vendor/jquery/jquery-3.2.1.min.js')}}"></script>
<script src="{{asset('frontend/vendor/jquery-migrate/jquery-migrate-3.0.1.min.js')}}"></script>
<script src="{{asset('frontend/vendor/cookie/jquery.cookie.js')}}"></script>
<script src="{{asset('frontend/vendor/bootstrap-datetimepicker/moment.js')}}"></script>
<script src="{{asset('frontend/vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js')}}"></script>
<script src="{{asset('frontend/vendor/popper/popper.min.js')}}"></script>
<script src="{{asset('frontend/vendor/bootstrap/bootstrap.min.js')}}"></script>
<script src="{{asset('frontend/vendor/waypoints/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('frontend/vendor/waypoints/sticky.min.js')}}"></script>
<script src="{{asset('frontend/vendor/imagesloaded/imagesloaded.pkgd.min.js')}}"></script>
<script src="{{asset('frontend/vendor/slick/slick.min.js')}}"></script>
<script src="{{asset('frontend/vendor/scroll-with-ease/jquery.scroll-with-ease.min.js')}}"></script>
<script src="{{asset('frontend/vendor/countTo/jquery.countTo.js')}}"></script>
<script src="{{asset('frontend/vendor/form-validation/jquery.form.js')}}"></script>
<script src="{{asset('frontend/vendor/form-validation/jquery.validate.min.js')}}"></script>

<!-- Custom Scripts -->
<script src="{{asset('frontend/js/app.js')}}"></script>
<script src="{{asset('frontend/js/app-shop.js')}}"></script>
<script src="{{asset('frontend/form/forms.js')}}"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
@yield('vendor-scripts')
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@yield('page-scripts')
<!-- END: Page JS-->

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
