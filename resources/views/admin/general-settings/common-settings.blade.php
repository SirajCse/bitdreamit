@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Common Setting')
@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Common Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="{{route('admin.general.common.settings')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Contact Information</p>
                                            </div>
                                            <div class="col-sm-4 mt-1">
                                                <h6>Mobile 1</h6>
                                                <input class="form-control form-control-sm" id="contact_mobile_1" name="contact_mobile_1" type="text" value="{{get_static_option('contact_mobile_1')}}"  placeholder="{{__('Mobile')}}">
                                            </div>
                                            <div class="col-sm-4 mt-1">
                                                <h6>Mobile 2</h6>
                                                <input class="form-control form-control-sm" id="contact_mobile_2" name="contact_mobile_2" type="text" value="{{get_static_option('contact_mobile_2')}}"  placeholder="{{__('Mobile')}}">
                                            </div>
                                            <div class="col-sm-4 mt-1">
                                                <h6>Mobile 3</h6>
                                                <input class="form-control form-control-sm" id="contact_mobile_3" name="contact_mobile_3" type="text" value="{{get_static_option('contact_mobile_3')}}"  placeholder="{{__('Mobile')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Contact Phone</h6>
                                                <input class="form-control form-control-sm" id="contact_phone" name="contact_phone" type="text" value="{{get_static_option('contact_phone')}}"  placeholder="{{__('Phone')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Email Address</h6>
                                                <input class="form-control form-control-sm" id="contact_email" name="contact_email" type="text" value="{{get_static_option('contact_email')}}"  placeholder="{{__('Email')}}">
                                            </div>

                                            <div class="col-sm-6 mt-1">
                                                <label for="textarea-counter">Contact Address</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="contact_address" rows="2" name="contact_address" placeholder="Please enter meta tags data">{{get_static_option('contact_address')}}</textarea>
                                                </fieldset>
                                            </div>

                                            <div class="col-sm-6 mt-1">
                                                <label for="textarea-counter">Google Map Location</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="google_map_location" rows="2" name="google_map_location" placeholder="Please enter meta tags data">{{get_static_option('google_map_location')}}</textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <label for="textarea-counter">Footer About Info</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="footer_about_information" rows="2" name="footer_about_information" placeholder="Please enter meta tags data">{{get_static_option('footer_about_information')}}</textarea>
                                                </fieldset>
                                            </div>

                                            <div class="col-sm-6 mt-1 clearfix">
                                            </div>

                                            <div class="col-sm-6 mt-1">
                                                <label for="textarea-counter">Header Logo</label>
                                                <small><span>height=(51px) width(355px)</span></small>

                                                    <div class="position-relative">
                                                        <div id="header_holder" class="text-center p-1">
                                                            <img src="{{get_static_option('header_logo_image')}}"
                                                                 alt="Header Logo" height="38px" width="267px">
                                                        </div>
                                                        <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="header_lfm" data-input="header_thumbnail"
                                                        data-preview="header_holder" class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                            <input id="header_thumbnail" hidden type="text"
                                                                   name="header_logo_image"
                                                                   value="{{get_static_option('header_logo_image')}}">
                                                        </div>

                                                    </div>
                                            </div>

                                            <div class="col-sm-6 mt-1 ">
                                                <label for="textarea-counter">Footer Logo</label>
                                                   <small><span>height=(51px) width(355px)</span></small>

                                                    <div class="position-relative">
                                                        <div id="footer_holder" class="text-center p-1">
                                                            <img src="{{get_static_option('footer_logo_image')}}"
                                                                 alt="Footer Logo" height="38px" width="267px">
                                                        </div>
                                                        <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="footer_lfm" data-input="footer_thumbnail"
                                                        data-preview="footer_holder" class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                            <input id="footer_thumbnail" hidden type="text"
                                                                   name="footer_logo_image"
                                                                   value="{{get_static_option('footer_logo_image')}}">
                                                        </div>

                                                    </div>
                                            </div>



                                            <div class="col-12">
                                                <p class="badge mt-1">Social Information</p>
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Facebook</h6>
                                                <input class="form-control form-control-sm" id="social_contact_facebook" name="social_contact_facebook" type="text" value="{{get_static_option('social_contact_facebook')}}"  placeholder="{{__('Facebook Link')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Twitter</h6>
                                                <input class="form-control form-control-sm" id="social_contact_twitter" name="social_contact_twitter" type="text" value="{{get_static_option('social_contact_twitter')}}"  placeholder="{{__('Twitter')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Google Plus</h6>
                                                <input class="form-control form-control-sm" id="social_contact_google_plus" name="social_contact_google_plus" type="text" value="{{get_static_option('social_contact_google_plus')}}"  placeholder="{{__('Google Plus')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Instagram</h6>
                                                <input class="form-control form-control-sm" id="social_contact_instagram" name="social_contact_instagram" type="text" value="{{get_static_option('social_contact_instagram')}}"  placeholder="{{__('Instagram')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Linkedin</h6>
                                                <input class="form-control form-control-sm" id="social_contact_linkedin" name="social_contact_linkedin" type="text" value="{{get_static_option('social_contact_linkedin')}}"  placeholder="{{__('Linkedin')}}">
                                            </div>
                                            <div class="col-sm-6 mt-1">
                                                <h6>Youtube</h6>
                                                <input class="form-control form-control-sm" id="social_contact_youtube" name="social_contact_youtube" type="text" value="{{get_static_option('social_contact_youtube')}}"  placeholder="{{__('Youtube')}}">
                                            </div>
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
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    {{--<script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>--}}
    <script>
        $('#header_lfm').filemanager('image');
        $('#footer_lfm').filemanager('image');
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };
        /*CKEDITOR.replace('home_call_us_section_short_note', options);*/
    </script>

@endsection
<!-- END: Page JS-->
