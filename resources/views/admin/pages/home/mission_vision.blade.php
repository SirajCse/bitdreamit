@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Mission & Vision')

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Mission, Vision & Principle</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="{{route('admin.homepage.mission.update')}}" method="POST"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                            <div class="col-12">
                                                    <p class="btn btn-light">Header Title</p>
                                                    <div class="pb-2">
                                                        <label>Header Title: </label>
                                                        <div class="position-relative">
                                                            <input type="text" id="header_title" name="mvs_header_title"
                                                                   required autocomplete="header_title"
                                                                   aria-label="header_title"
                                                                   value="{{get_static_option('mvs_header_title')}}"
                                                                   class="form-control" placeholder="Header Title">
                                                        </div>
                                                    </div>

                                                    <label for="pt-2 textarea-counter">Short Description</label>
                                                    <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="header_short_description"
                                                              rows="4" name="mvs_header_short_description"
                                                              placeholder="Please enter short description">{{get_static_option('mvs_header_short_description')}}</textarea>
                                                    </fieldset>
                                            </div>

                                            <div class="col-12 pt-2">
                                                    <ul class="nav nav-tabs" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" id="mission-tab" data-toggle="tab"
                                                               href="#mission" aria-controls="mission" role="tab"
                                                               aria-selected="true">
                                                                {{--<i class="bx bxl-invision align-middle"></i>--}}
                                                                <span class="align-middle">Mission</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="vision-tab" data-toggle="tab"
                                                               href="#vision" aria-controls="vision" role="tab"
                                                               aria-selected="false">
                                                                {{--<i class="bx bx-user align-middle"></i>--}}
                                                                <span class="align-middle">Vision</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="principle-tab" data-toggle="tab"
                                                               href="#principle" aria-controls="principle" role="tab"
                                                               aria-selected="false">
                                                                {{--<i class="bx bx-message-square align-middle"></i>--}}
                                                                <span class="align-middle">Principle</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                        <div class="tab-pane active row" id="mission" aria-labelledby="mission-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="pr-2 col-sm-6">
                                                                    <label for="pt-2">Mission Title: </label>

                                                                        <input type="text" id="mission_title"
                                                                               name="mission_title"
                                                                               required autocomplete="mission_title"
                                                                               aria-label="Mission Title"
                                                                               class="form-control"
                                                                               value="{{get_static_option('mission_title')}}"
                                                                               placeholder="Mission Title">

                                                                </div>

                                                                <div class="col-sm-6">
                                                                    <label>Mission Icon: </label>
                                                                    <div class="position-relative pb-2">
                                                                        <input type="text" id="mission_icon"
                                                                               name="mission_icon"
                                                                               required autocomplete="mission_icon"
                                                                               aria-label="mission_icon"
                                                                               class="form-control"
                                                                               value="{{get_static_option('mission_icon')}}"
                                                                               placeholder="Mission Icon">
                                                                    </div></div>
                                                            </div>
                                                            <label for="textarea-counter">Short Description</label>
                                                            <fieldset class="form-label-group mb-2">
                                                                    <textarea class="form-control "
                                                                              id="mission_short_description"
                                                                              rows="4" name="mission_short_description"
                                                                              placeholder="Please enter short description">{{get_static_option('mission_short_description')}}</textarea>
                                                            </fieldset>
                                                            <label for="textarea-counter">Description</label>
                                                            <fieldset class="form-label-group">
                                                                    <textarea class="form-control "
                                                                              id="mission_description" rows="4"
                                                                              name="mission_description"
                                                                              placeholder="Please enter description">{{get_static_option('mission_description')}}</textarea>
                                                            </fieldset>
                                                        </div>
                                                        <div class="tab-pane row" id="vision" aria-labelledby="vision-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="pr-2 col-sm-6">
                                                                    <label for="pt-2">Vision Title: </label>

                                                                    <input type="text" id="vision_title"
                                                                           name="vision_title"
                                                                           required autocomplete="vision_title"
                                                                           aria-label="Vision Title"
                                                                           class="form-control"
                                                                           value="{{get_static_option('vision_title')}}"
                                                                           placeholder="vision Title">

                                                                </div>

                                                                <div class="col-sm-6">
                                                                    <label>Vision Icon: </label>
                                                                    <div class="position-relative pb-2">
                                                                        <input type="text" id="vision_icon"
                                                                               name="vision_icon"
                                                                               required autocomplete="vision_icon"
                                                                               aria-label="vision_icon"
                                                                               class="form-control"
                                                                               value="{{get_static_option('vision_icon')}}"
                                                                               placeholder="Vision Icon">
                                                                    </div></div>
                                                            </div>
                                                            <label for="textarea-counter">Short Description</label>
                                                            <fieldset class="form-label-group mb-2">
                                                                    <textarea class="form-control "
                                                                              id="vision_short_description"
                                                                              rows="4" name="vision_short_description"
                                                                              placeholder="Please enter short description">{{get_static_option('vision_short_description')}}</textarea>
                                                            </fieldset>

                                                            <label for="textarea-counter">Description</label>
                                                            <fieldset class="form-label-group">
                                                                    <textarea class="form-control "
                                                                              id="vision_description" rows="4"
                                                                              name="vision_description"
                                                                              placeholder="Please enter description">{{get_static_option('vision_description')}}</textarea>
                                                            </fieldset>
                                                        </div>
                                                        <div class="tab-pane row" id="principle" aria-labelledby="principle-tab" role="tabpanel">
                                                            <div class="row">
                                                                <div class="pr-2 col-sm-6">
                                                                    <label for="pt-2">Principle Title: </label>

                                                                    <input type="text" id="principle_title"
                                                                           name="principle_title"
                                                                           required autocomplete="principle_title"
                                                                           aria-label="Principle Title"
                                                                           class="form-control"
                                                                           value="{{get_static_option('principle_title')}}"
                                                                           placeholder="principle Title">

                                                                </div>

                                                                <div class="col-sm-6">
                                                                    <label>Principle Icon: </label>
                                                                    <div class="position-relative pb-2">
                                                                        <input type="text" id="principle_icon"
                                                                               name="principle_icon"
                                                                               required autocomplete="principle_icon"
                                                                               aria-label="principle_icon"
                                                                               class="form-control"
                                                                               value="{{get_static_option('principle_icon')}}"
                                                                               placeholder="Principle Icon">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <label for="textarea-counter">Short Description</label>
                                                            <fieldset class="form-label-group mb-2">
                                                                    <textarea class="form-control "
                                                                              id="vision_short_description"
                                                                              rows="4" name="vision_short_description"
                                                                              placeholder="Please enter short description">{{get_static_option('principle_short_description')}}</textarea>
                                                            </fieldset>

                                                            <label for="textarea-counter">Description</label>
                                                            <fieldset class="form-label-group">
                                                                    <textarea class="form-control "
                                                                              id="vision_description" rows="4"
                                                                              name="vision_description"
                                                                              placeholder="Please enter description">{{get_static_option('principle_description')}}</textarea>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                            </div>

                                            <div class="col-12 d-flex justify-content-center mt-1">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1 mt-1">Update
                                                </button>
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
        CKEDITOR.replace('mission_description', options);
        CKEDITOR.replace('vision_description', options);
        CKEDITOR.replace('principle_description', options);
    </script>
@endsection
<!-- END: Page JS-->
