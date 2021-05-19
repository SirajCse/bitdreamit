@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Service Create')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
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
        <form action="{{route('admin.service.update',$service)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <input type="hidden" name="id" value="{{$service->id}}">
            <div class="row">
            <!-- Notification Widget Starts -->
                <div class="col-lg-9 pr-2">
                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center">
                                Content Details </h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-2">
                            <div class="form-group">
                                <div class="controls">
                                    <label>Title</label>
                                    <input type="text" id="title" class="form-control" name="title" placeholder="Title" value="{{$service->title}}" required data-validation-required-message="This title field is required">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="controls">
                                    <label>Subtitle</label>
                                    <input type="text" id="subtitle" class="form-control" name="subtitle" placeholder="Subtitle" value="{{$service->subtitle}}" >
                                </div>
                            </div>
                            <div class="position-relative ">
                                <label for="textarea-counter">Short Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="short_description" rows="4" required name="excerpt"
                                              placeholder="Please short description">{{$service->excerpt}}
                                    </textarea>
                                </fieldset>
                            </div>

                            <div class="position-relative ">
                                <label for="textarea-counter">Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="description" rows="4" name="description" required placeholder="Please description">
                                        {{$service->description}}
                                    </textarea>
                                </fieldset>
                            </div>

                            <div class="position-relative pt-2 ">
                                <label for="textarea-counter">Benefits</label>
                                <fieldset class="form-label-group mb-0">
                                    <div class="form repeater-default">
                                        <div data-repeater-list="benefits">

                                            <div class="row justify-content-between">
                                            <div class="col-md-3 col-sm-12">
                                                <div class="form-group">
                                                    <span class="input-group-text">Icon</span>
                                                </div>

                                            </div>
                                            <div class="col-md-7 col-sm-12">
                                                <div class="form-group">
                                                    <span class="input-group-text ">Title</span>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                            </div>
                                            </div>
                                            @foreach (json_decode($service->benefits) as $benefit)
                                                <div data-repeater-item>
                                                    <div class="row justify-content-between">
                                                        <div class="col-md-3 col-sm-12">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" name="icon" value="{{$benefit->icon}}" placeholder="Icon">
                                                            </div>

                                                        </div>
                                                        <div class="col-md-7 col-sm-12">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" name="title" value="{{$benefit->title}}" placeholder="Title">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-12 form-group d-flex">
                                                            <button
                                                                class="btn btn-danger btn-sm text-nowrap"
                                                                data-repeater-delete type="button">
                                                                Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="form-group">
                                            <div class="col p-0">
                                                <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                                    Add
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                            <div class="position-relative pt-2 ">
                                <label for="textarea-counter">FAQs</label>
                                <fieldset class="form-label-group mb-0">
                                    <div class="form repeater-default">
                                        <div data-repeater-list="faqs">
                                            @foreach (json_decode($service->faqs) as $faq)

                                            <div data-repeater-item>
                                                <div class="row justify-content-between">
                                                    <div class="col-md-12 col-sm-12">
                                                        <div class="input-group">
                                                            <span class="input-group-text">Question</span>
                                                            <input type="text" class="form-control" name="question" value="{{$faq->question}}" placeholder="Question">
                                                        </div>

                                                    </div>
                                                    <div class="col-md-12 col-sm-12">
                                                        <div class="input-group">
                                                            <span class="input-group-text">Answer</span>
                                                            <textarea type="text" class="form-control" name="answer"  placeholder="Answer">{{$faq->answer}}
                                                            </textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-sm-12 form-group d-flex align-content-center">
                                                        <button class="btn btn-danger btn-sm text-nowrap align-content-center" data-repeater-delete type="button">
                                                            Delete
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        <div class="form-group">
                                            <div class="col p-0">
                                                <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                                    Add
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>

                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom form-inline">
                            <h4 class="card-title d-flex align-items-center pl-2"> Search Engine Optimize</h4>
                            <button id="edit_seo" class="btn btn-light-danger btn-sm">
                                <i class="bx bx-data"></i> Edit SEO
                            </button>
                        </div>
                        <div id="seo_unlock" class="card-content pr-2 pl-2 pb-2" hidden>
                            <div class="form-group">
                                <div class="controls">
                                    <label>Meta Tag</label>
                                    <input type="text" class="form-control" name="meta_tags" placeholder="Meta Tag" value="{{$service->meta_tags}}" >
                                </div>
                            </div>
                            <div class="position-relative ">
                                <label for="textarea-counter">Meta Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="meta_description" rows="4" name="meta_description"
                                              placeholder="Please meta description">
                                        {{$service->meta_description}}
                                    </textarea>
                                </fieldset>
                            </div>
                        </div>
                    </div>


                </div>
                <!-- Notification Widget Ends -->
                <!-- Task App Widget Starts -->
                <div class="col-lg-3">
                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Publish</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1 text-center">
                            <div class="pb-2 text-center">
                                <select class="form-control ui-select ui-select" id="status" name="status">
                                    <option value="publish" @if ($service->status=='publish') selected @endif>Published</option>
                                    <option value="draft" @if ($service->status=='draft') selected @endif>Draft</option>
                                    <option value="pending" @if ($service->status=='pending') selected @endif>Pending</option>
                                </select>
                            </div>
                            <button type="submit" name="submit" value="save" class="btn btn-info btn-sm">
                                <i class="fa fa-save"></i> Save
                            </button>
                            &nbsp;
                            <button type="submit" name="submit" value="apply"
                                    class="btn btn-success btn-sm">
                                <i class="fa fa-check-circle"></i> Save &amp; Edit
                            </button>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Image</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <div class="position-relative">
                                <div id="holder" class="text-center p-1">
                                    <img src="{{$service->thumb()}}" alt="service image"  height="120px">
                                </div>
                                <div class="text-center">
                               <span class="input-group-btn text-center">
                                 <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                   <i class="fa fa-picture-o"></i>
                                     Choose
                                 </a>
                               </span>
                                    <input id="thumbnail"  hidden type="text" name="image" value="{{$service->image}}">
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Feature On/Off </h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <div class="custom-control custom-switch  text-center mr-2 mb-1">
                                <input type="checkbox" class="custom-control-input " @if ($service->feature=='on') checked @endif name="feature" id="feature">
                                <label class="custom-control-label " for="feature">
                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Icon</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            {{--<select class="form-control select2" id="category_id" name="categories_id">
                                <option value="">Select Service Category</option>
                                @foreach($service_category as $key => $value  )
                                    <option value="{{$key}}" @if ($service->categories_id==$key) selected @endif >{{$value}}</option>
                                @endforeach
                            </select>--}}
                            <input type="text"  class="form-control" name="icon" placeholder="icon"  value="{{$service->icon}}"  data-validation-required-message="This slug field is required">
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>

@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="//cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
    <script>
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };
    </script>
    <script>
        CKEDITOR.replace('description', options);
        /*CKEDITOR.replace('short_description', options);*/
        /*CKEDITOR.replace('meta_description', options);*/
    </script>

@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/forms/select/form-select2.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    <script>
        $(document).ready(function () {
            $(document).on('click', '#edit_seo', function (e) {
                e.preventDefault();
                $('#seo_unlock').removeAttr('hidden');
            });
        });
        $('#lfm').filemanager('image');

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

@endsection
