@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','App Licence Edit')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/pickers/pickadate/pickadate.css')}}">
@endsection
{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">
@endsection
@section('content')

    <!-- Widgets Advance start -->
    <section id="widgets-advance">
        <form action="{{route('admin.app.licence.update',$team->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{@$team->id}}">
            @method('PUT')
            @include('admin.app-licence.form')
        </form>
    </section>

@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/forms/select/select2.full.min.js')}}"></script>

    <script src="{{asset('backend/vendors/js/pickers/pickadate/picker.js')}}"></script>
    <script src="{{asset('backend/vendors/js/pickers/pickadate/picker.date.js')}}"></script>

@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/forms/select/form-select2.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            $('.date').pickadate({
                format: 'mm/d/yyyy'
            });
            });
    </script>
@endsection
