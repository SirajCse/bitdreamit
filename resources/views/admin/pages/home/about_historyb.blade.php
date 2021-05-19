@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','About History Setting')
@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">About Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="{{route('admin.homepage.about.update')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                            <div class="col-12">
                                                <p class="btn btn-light-primary">Home Page Information</p>
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Title Home Page</h6>
                                                <input class="form-control " required id="homepage_about_title" name="homepage_about_title" type="text" value="{{get_static_option('homepage_about_title')}}"  placeholder="{{__('Homepage About Title')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Subtitle Home Page</h6>
                                                <input class="form-control " required id="homepage_about_sub_title" name="homepage_about_sub_title" type="text" value="{{get_static_option('homepage_about_sub_title')}}"  placeholder="{{__('Homepage About Subtitle')}}">
                                            </div>

                                            <div class="col-sm-6 mt-1">
                                                <h6>If Any Link</h6>
                                                <input class="form-control " id="homepage_about_link" name="homepage_about_link" type="text" value="{{get_static_option('homepage_about_link')}}"  placeholder="{{__('Link')}}">
                                            </div>

                                            <div class="col-sm-12 mt-1">
                                                <label for="textarea-counter">Video Embed URl</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="homepage_about_video_url" rows="3" name="homepage_about_video_url" placeholder="Single or Multiple url of videos">{{get_static_option('homepage_about_video_url')}}</textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-12 mt-1">
                                                <label for="textarea-counter">Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="aboutpage_header_description" rows="4" name="aboutpage_header_description" placeholder="Short Description">{{get_static_option('aboutpage_header_description')}}</textarea>
                                                </fieldset>
                                            </div>

                                            <div class="col-12 pt-2">
                                                <p class="btn btn-light-primary">About Page Information</p>
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>About Page Title</h6>
                                                <input class="form-control " id="about_page_title" name="about_page_title" type="text" value="{{get_static_option('about_page_title')}}"  placeholder="{{__('Title')}}">
                                            </div>

                                            <div class="col-sm-6 mt-1">
                                                <h6>About Page Subtitle</h6>
                                                <input class="form-control " id="about_page_subtitle" name="about_page_subtitle" type="text" value="{{get_static_option('about_page_subtitle')}}"  placeholder="{{__('Mobile')}}">
                                            </div>

                                            <div class="col-sm-12 mt-1">
                                                <label for="textarea-counter">Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="about_page_description" rows="4" name="about_page_description" placeholder="Please enter meta tags data">{{get_static_option('about_page_description')}}</textarea>
                                                </fieldset>
                                            </div>

                                        <div class="col-12 d-flex justify-content-center mt-1">
                                            <button type="submit" class="btn btn-primary mr-1 mb-1 mt-1">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Vertical form layout section end -->

@endsection


<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/navs/navs.js')}}"></script>
    <script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>
    <script>
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };
        CKEDITOR.replace('homepage_about_description', options);
        CKEDITOR.replace('about_page_description', options);
    </script>
    <script>
        /*ClassicEditor
            .create( document.querySelector( '#mission_description' ) )
            .then( editor => {
                console.log( editor );
            } )
            .catch( error => {
                console.error( error );
            } );*/

    </script>
@endsection
<!-- END: Page JS-->
