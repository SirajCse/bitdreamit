@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Home Page Setting')
@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Home Page Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="{{route('admin.homepage.setting.update')}}" method="POST"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">

                                        <div class="col-12">
                                            <p class="btn btn-light-primary">Home Page Section On/Off</p>
                                            <div class="clearfix"></div>


                                            {{-- <div class="custom-control custom-switch custom-control-inline mr-2 mb-1">
                                                 <h6>Home Slider</h6>
                                                 <input type="checkbox" class="custom-control-input " name="home_slider_section" @if (get_static_option('home_slider_section')=='on') checked @endif id="home_slider_section">
                                                 <label class="custom-control-label " for="home_slider_section">
                                                     <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                     <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                 </label>
                                             </div>--}}

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Key Features</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_key_features_section"
                                                       @if (get_static_option('home_key_features_section')=='on') checked
                                                       @endif id="home_key_features_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_key_features_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Welcome Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_welcome_section"
                                                       @if (get_static_option('home_welcome_section')=='on') checked
                                                       @endif id="home_welcome_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_welcome_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Departments Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_departments_section"
                                                       @if (get_static_option('home_departments_section')=='on') checked
                                                       @endif id="home_departments_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_departments_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Mission & Vision Statement Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_mission_vision_section"
                                                       @if (get_static_option('home_mission_vision_section')=='on') checked
                                                       @endif id="home_mission_vision_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_mission_vision_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Service Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_services_section"
                                                       @if (get_static_option('home_services_section')=='on') checked
                                                       @endif id="home_services_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_services_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>


                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Single Service Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_single_services_section"
                                                       @if (get_static_option('home_single_services_section')=='on') checked
                                                       @endif id="home_single_services_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_single_services_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>FAQ Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_faq_section"
                                                       @if (get_static_option('home_faq_section')=='on') checked
                                                       @endif id="home_faq_section">
                                                <label class="custom-control-label pl-2 pr-2" for="home_faq_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Blog Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_blog_section"
                                                       @if (get_static_option('home_blog_section')=='on') checked
                                                       @endif id="home_blog_section">
                                                <label class="custom-control-label pl-2 pr-2" for="home_blog_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Appointments Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_appointments_section"
                                                       @if (get_static_option('home_appointments_section')=='on') checked
                                                       @endif id="home_appointments_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_appointments_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Exceptional Service</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_exceptional_service_section"
                                                       @if (get_static_option('home_exceptional_service_section')=='on') checked
                                                       @endif id="home_exceptional_service_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_exceptional_service_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Testimonials Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_testimonials_section"
                                                       @if (get_static_option('home_testimonials_section')=='on') checked
                                                       @endif id="home_testimonials_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_testimonials_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>
                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Call Us Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_call_us_section"
                                                       @if (get_static_option('home_call_us_section')=='on') checked
                                                       @endif id="home_call_us_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_call_us_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Additional Services Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-6 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_additional_services_title"
                                                       name="home_additional_services_title" type="text"
                                                       value="{{get_static_option('home_additional_services_title')}}"
                                                       placeholder="{{__('Additional Services')}}">
                                            </div>

                                            <div class="col-sm-6">
                                                <h6>Image <small><span>height=(600px) width(960px)</span></small></h6>

                                                <div class="position-relative">
                                                    <div id="holder" class="text-center p-1">
                                                        <img src="{{get_static_option('home_additional_services_image')}}"
                                                             alt="blog image" height="120px" width="150px">
                                                    </div>
                                                    <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="lfm" data-input="thumbnail" data-preview="holder"
                                                        class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                        <input id="thumbnail" hidden type="text" name="home_additional_services_image"
                                                               value="{{get_static_option('home_additional_services_image')}}">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Single Services Section</p>
                                        </div>
                                        <div class="col-12">
                                            <div class="col-sm-6 mt-1">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_single_services_title"
                                                       name="home_single_services_title" type="text"
                                                       value="{{get_static_option('home_single_services_title')}}"
                                                       placeholder="{{__('Single Services Title')}}">
                                            </div>

                                        </div>


                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Appointments Section Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-6 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_appointments_services_title"
                                                       name="home_appointments_services_title" type="text"
                                                       value="{{get_static_option('home_appointments_services_title')}}"
                                                       placeholder="{{__('Appointments Services Title')}}">
                                            </div>
                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="home_appointments_services_subtitle"
                                                       name="home_appointments_services_subtitle" type="text"
                                                       value="{{get_static_option('home_appointments_services_subtitle')}}"
                                                       placeholder="{{__('Appointments Services Subtitle')}}">
                                            </div>

                                            <div class="col-sm-6">
                                                <h6>Image <small><span>height=(580px) width(1920px)</span></small></h6>

                                                <div class="position-relative">
                                                    <div id="appointment_holder" class="text-center p-1">
                                                        <img
                                                            src="{{get_static_option('home_appointments_services_image')}}"
                                                            alt="appointment image" height="120px" width="200px">
                                                    </div>
                                                    <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="appointment_lfm" data-input="appointment_thumbnail"
                                                        data-preview="appointment_holder" class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                        <input id="appointment_thumbnail" hidden type="text"
                                                               name="home_appointments_services_image"
                                                               value="{{get_static_option('home_appointments_services_image')}}">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Faq Section Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-6 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_faq_section_title"
                                                       name="home_faq_section_title" type="text"
                                                       value="{{get_static_option('home_faq_section_title')}}"
                                                       placeholder="{{__('FAQ Section Title')}}">
                                            </div>
                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="home_faq_section_subtitle"
                                                       name="home_faq_section_subtitle" type="text"
                                                       value="{{get_static_option('home_faq_section_subtitle')}}"
                                                       placeholder="{{__('FAQs Subtitle')}}">
                                            </div>

                                            <div class="col-sm-6">
                                                <h6>Image <small><span>height=(1365px) width(1380px)</span></small></h6>

                                                <div class="position-relative">
                                                    <div id="faq_holder" class="text-center p-1">
                                                        <img src="{{get_static_option('home_faq_section_image')}}"
                                                             alt="blog image" height="120px" width="130px" >
                                                    </div>
                                                    <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="faq_lfm" data-input="faq_thumbnail"
                                                        data-preview="faq_holder" class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                        <input id="faq_thumbnail" hidden type="text"
                                                               name="home_faq_section_image"
                                                               value="{{get_static_option('home_faq_section_image')}}">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Call Us Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-6 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_call_us_section_title"
                                                       name="home_call_us_section_title" type="text"
                                                       value="{{get_static_option('home_call_us_section_title')}}"
                                                       placeholder="{{__('Call Us Title')}}">
                                            </div>
                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="home_call_us_section_subtitle"
                                                       name="home_call_us_section_subtitle" type="text"
                                                       value="{{get_static_option('home_call_us_section_subtitle')}}"
                                                       placeholder="{{__('Call Us Subtitle')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <div class="position-relative ">
                                                    <label for="textarea-counter">Short Note</label>
                                                    <fieldset class="form-label-group mb-0">
                                                            <textarea class="form-control @error('home_call_us_section_short_note') is-invalid @enderror"
                                                                      id="home_call_us_section_short_note" rows="4" name="home_call_us_section_short_note"
                                                                      placeholder="Please Short Note">{{get_static_option('home_call_us_section_short_note')}}</textarea>
                                                    </fieldset>
                                                    @error('home_call_us_section_short_note')
                                                    <div class="invalid-feedback">
                                                        <i class="bx bx-radio-circle"></i>
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Image <small><span>height=(488px) width(654px)</span></small></h6>

                                                <div class="position-relative">
                                                    <div id="call_holder" class="text-center p-1">
                                                        <img src="{{get_static_option('home_call_us_section_image')}}"
                                                             alt="blog image" height="120px" width="160px">
                                                    </div>
                                                    <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="call_lfm" data-input="call_thumbnail"
                                                        data-preview="call_holder" class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                        <input id="call_thumbnail" hidden type="text"
                                                               name="home_call_us_section_image"
                                                               value="{{get_static_option('home_call_us_section_image')}}">
                                                    </div>

                                                </div>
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

    <script>
        $('#lfm').filemanager('image');
        $('#appointment_lfm').filemanager('image');
        $('#faq_lfm').filemanager('image');
        $('#call_lfm').filemanager('image');
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };
        /*CKEDITOR.replace('home_call_us_section_short_note', options);*/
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
