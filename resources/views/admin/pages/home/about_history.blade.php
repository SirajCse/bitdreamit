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
                            <form action="{{route('admin.homepage.about.update')}}" method="POST"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">

                                        <div class="col-12">
                                            <p class="btn btn-light-primary">Home Page Information</p>
                                        </div>
                                        <div class="col-sm-6 mt-1">
                                            <h6>Title Home Page</h6>
                                            <input class="form-control " required id="homepage_about_title"
                                                   name="homepage_about_title" type="text"
                                                   value="{{get_static_option('homepage_about_title')}}"
                                                   placeholder="{{__('Homepage About Title')}}">
                                        </div>
                                        <div class="col-sm-6 mt-1">
                                            <h6>Subtitle Home Page</h6>
                                            <input class="form-control " required id="homepage_about_sub_title"
                                                   name="homepage_about_sub_title" type="text"
                                                   value="{{get_static_option('homepage_about_sub_title')}}"
                                                   placeholder="{{__('Homepage About Subtitle')}}">
                                        </div>

                                        <div class="col-sm-6 mt-1">
                                            <h6>If Any Link</h6>
                                            <input class="form-control " id="homepage_about_link"
                                                   name="homepage_about_link" type="text"
                                                   value="{{get_static_option('homepage_about_link')}}"
                                                   placeholder="{{__('Link')}}">
                                        </div>

                                        <div class="col-sm-12 mt-1">
                                            <label for="textarea-counter">Video Embed URl</label>
                                            <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="homepage_about_video_url" rows="3"
                                                          name="homepage_about_video_url"
                                                          placeholder="Single or Multiple url of videos">{{get_static_option('homepage_about_video_url')}}</textarea>
                                            </fieldset>
                                        </div>
                                        <div class="col-sm-12 mt-1">
                                            <label for="textarea-counter">Description</label>
                                            <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="homepage_about_description" rows="4"
                                                          name="homepage_about_description"
                                                          placeholder="Short Description">{{get_static_option('homepage_about_description')}}</textarea>
                                            </fieldset>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">About Page Section On/Off</p>
                                            <div class="clearfix"></div>
                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Main Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="about_page_main_section"
                                                       @if (get_static_option('about_page_main_section')=='on') checked
                                                       @endif id="about_page_main_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="about_page_main_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Advantages Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="about_page_advantages_section"
                                                       @if (get_static_option('about_page_advantages_section')=='on') checked
                                                       @endif id="about_page_advantages_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="about_page_advantages_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Key Feature Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="about_page_key_feature_section"
                                                       @if (get_static_option('about_page_key_feature_section')=='on') checked
                                                       @endif id="about_page_key_feature_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="about_page_key_feature_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Mission & Vision Statement Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="about_page_banner_section"
                                                       @if (get_static_option('about_page_banner_section')=='on') checked
                                                       @endif id="about_page_banner_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="about_page_banner_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Office Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="about_page_office_section"
                                                       @if (get_static_option('about_page_office_section')=='on') checked
                                                       @endif id="about_page_office_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="about_page_office_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Main Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-6 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="about_page_main_section_title"
                                                       name="about_page_main_section_title" type="text"
                                                       value="{{get_static_option('about_page_main_section_title')}}"
                                                       placeholder="{{__('Section Title')}}">
                                            </div>
                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="about_page_main_section_subtitle"
                                                       name="about_page_main_section_subtitle" type="text"
                                                       value="{{get_static_option('about_page_main_section_subtitle')}}"
                                                       placeholder="{{__('Section Subtitle')}}">
                                            </div>

                                            <div class="col-sm-12">
                                                <h6>Image <small><span>height=(1365px) width(1380px)</span></small></h6>

                                                <div class="position-relative">
                                                    <div id="main_holder" class="text-center p-1">
                                                        @foreach(explode(',',get_static_option('about_page_main_section_image')) as $image)
                                                        <img src="{{url('/').$image}}" alt="blog image" height="120px" width="130px">
                                                        @endforeach
                                                    </div>
                                                    <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="main_lfm" data-input="main_thumbnail"
                                                        data-preview="main_holder" class="btn btn-light-info">
                                                         New
                                                     </a>
                                                       <a id="main_add_lfm" data-input="main_add_thumbnail"  data-preview="main_holder" class="btn-light-secondary btn">
                                                         Add with Previous
                                                     </a>
                                                   </span>
                                                        <input id="main_thumbnail" hidden type="text"  name="about_page_main_section_image" value="{{get_static_option('about_page_main_section_image')}}">
                                                        <input id="main_add_thumbnail" hidden type="text"  name="about_page_main_section_image1">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 mt-1">
                                                <label for="textarea-counter">Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="about_page_main_description" rows="4"
                                                          name="about_page_main_description"
                                                          placeholder="Please enter meta tags data">{{get_static_option('about_page_main_description')}}</textarea>
                                                </fieldset>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Our Advantages</p>
                                        </div>
                                        <div class="col-sm-6 mt-1">
                                            <h6>Advantages Title</h6>
                                            <input class="form-control " id="about_page_advantages_title" name="about_page_advantages_title"
                                                   type="text" value="{{get_static_option('about_page_advantages_title')}}"
                                                   placeholder="{{__('Title')}}">
                                        </div>

                                        <div class="col-sm-6">
                                            <h6>Image {{--<small><span>height=(600px) width(960px)</span></small>--}}</h6>

                                            <div class="position-relative">
                                                <div id="holder" class="text-center p-1">
                                                    <img src="{{get_static_option('about_page_advantage_image')}}"
                                                         alt="blog image" height="120px" width="150px">
                                                </div>
                                                <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="advantage_lfm" data-input="thumbnail" data-preview="holder"
                                                        class="btn btn-primary">
                                                       <i class="fa fa-picture-o"></i>
                                                         Choose
                                                     </a>
                                                   </span>
                                                    <input id="thumbnail" hidden type="text" name="about_page_advantage_image"
                                                           value="{{get_static_option('about_page_advantage_image')}}">
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-sm-12 pt-2">
                                            <label for="list">Advantage List </label>
                                            <div class="form repeater-default">
                                                <div data-repeater-list="advantage_list">
                                                    @if (is_null(get_static_option('about_page_advantage_list')))
                                                        <div data-repeater-item>
                                                            <div class="row justify-content-between">
                                                                <div class="col-md-8 col-sm-12 form-group">
                                                                    <input type="text" class="form-control" id="list" name="list"  placeholder="Specialists as One Team">
                                                                </div>
                                                                <div class="col-md-2 col-sm-12 form-group d-flex align-items-center pt-2">
                                                                    <button class="btn btn-danger text-nowrap px-1" data-repeater-delete type="button">
                                                                        <i class="bx bx-x"></i>
                                                                        Delete
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @foreach (json_decode(get_static_option('about_page_advantage_list')) as $item)
                                                        <div data-repeater-item>
                                                            <div class="row justify-content-between">
                                                                <div class="col-md-8 col-sm-12 form-group">
                                                                    <input type="text" class="form-control" id="list" name="list" value="{{$item->list}}" placeholder="Specialists as One Team">
                                                                </div>
                                                                <div class="col-md-2 col-sm-12 form-group d-flex align-items-center pt-2">
                                                                    <button class="btn btn-danger text-nowrap px-1" data-repeater-delete type="button">
                                                                        <i class="bx bx-x"></i>
                                                                        Delete
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="form-group">
                                                    <div class="col p-0">
                                                        <button class="btn btn-primary" data-repeater-create type="button">
                                                            <i class="bx bx-plus"></i>  Add </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Office Section</p>
                                        </div>
                                        <div class="col-sm-6 mt-1">
                                            <h6>Title</h6>
                                            <input class="form-control " id="about_page_office_title" name="about_page_office_title"
                                                   type="text" value="{{get_static_option('about_page_office_title')}}"
                                                   placeholder="{{__('Title')}}">
                                        </div>

                                        <div class="col-sm-6 mt-1">
                                            <label for="textarea-counter">Short Description</label>
                                            <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="about_page_office_short_description" rows="3"
                                                          name="about_page_office_short_description"
                                                          placeholder="office Short Description">{{get_static_option('about_page_office_short_description')}}</textarea>
                                            </fieldset>
                                        </div>


                                        <div class="col-sm-12">
                                            <h6>Image {{--<small><span>height=(1365px) width(1380px)</span></small>--}}</h6>
                                            <div class="position-relative">
                                                <div id="office_holder" class="text-center p-1">
                                                    @foreach(explode(',',get_static_option('about_page_office_section_image')) as $image)
                                                        <img src="{{url('/').$image}}" alt="office image" height="120px" width="130px">
                                                    @endforeach
                                                </div>
                                                <div class="text-center">
                                                   <span class="input-group-btn text-center">
                                                     <a id="office_lfm" data-input="office_thumbnail"
                                                        data-preview="office_holder" class="btn btn-light-info">
                                                         New
                                                     </a>
                                                       <a id="office_add_lfm" data-input="office_add_thumbnail"  data-preview="office_holder" class="btn-light-secondary btn">
                                                         Add with Previous
                                                     </a>
                                                   </span>
                                                    <input id="office_thumbnail" hidden type="text"  name="about_page_office_section_image" value="{{get_static_option('about_page_office_section_image')}}">
                                                    <input id="office_add_thumbnail" hidden type="text"  name="about_page_office_section_image1">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 pt-2">
                                            <label for="list">Amenities List </label>
                                            <div class="form repeater-default">
                                                <div data-repeater-list="amenities_list">
                                                    @if (is_null(get_static_option('about_page_amenities_list')))
                                                        <div data-repeater-item>
                                                            <div class="row justify-content-between">
                                                                <div class="col-md-8 col-sm-12 form-group">
                                                                    <input type="text" class="form-control" id="list" name="list"  placeholder="Specialists as One Team">
                                                                </div>
                                                                <div class="col-md-2 col-sm-12 form-group d-flex align-items-center pt-2">
                                                                    <button class="btn btn-danger text-nowrap px-1" data-repeater-delete type="button">
                                                                        <i class="bx bx-x"></i>
                                                                        Delete
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        @foreach (json_decode(get_static_option('about_page_amenities_list')) as $item)
                                                            <div data-repeater-item>
                                                                <div class="row justify-content-between">
                                                                    <div class="col-md-8 col-sm-12 form-group">
                                                                        <input type="text" class="form-control" id="list" name="list" value="{{$item->list}}" placeholder="Specialists as One Team">
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 form-group d-flex align-items-center pt-2">
                                                                        <button class="btn btn-danger text-nowrap px-1" data-repeater-delete type="button">
                                                                            <i class="bx bx-x"></i>
                                                                            Delete
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif

                                                </div>
                                                <div class="form-group">
                                                    <div class="col p-0">
                                                        <button class="btn btn-primary" data-repeater-create type="button">
                                                            <i class="bx bx-plus"></i>  Add </button>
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

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
@endsection

<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/navs/navs.js')}}"></script>
    <script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script>
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };
        $('#advantage_lfm').filemanager('image');
        $('#office_lfm').filemanager('image');
        $('#office_add_lfm').filemanager('image');
        $('#main_lfm').filemanager('image');
        $('#main_add_lfm').filemanager('image');
        CKEDITOR.replace('homepage_about_description', options);
        CKEDITOR.replace('about_page_main_description', options);

        $('.repeater-default').repeater({
            show: function () {
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });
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

