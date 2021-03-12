@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Blog Create')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
@endsection
{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tag/jquery.tag-editor.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">
@endsection
@section('content')

    <!-- Widgets Advance start -->
    <section id="widgets-advance">

        <form action="{{route('admin.blog.store')}}" method="post" enctype="multipart/form-data">
            @csrf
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
                                    <label for="title">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" placeholder="title" value="{{ old('title') }}" required data-validation-required-message="This title field is required">
                                    @error('title')
                                    <div class="invalid-feedback">
                                        <i class="bx bx-radio-circle"></i>
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="controls">
                                    <label>Slug</label>
                                    <input type="text" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" name="slug" value="{{ old('slug') }}" placeholder="slug"  data-validation-required-message="This slug field is required">
                                    @error('slug')
                                    <div class="invalid-feedback">
                                        <i class="bx bx-radio-circle"></i>
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>


                            <div class="position-relative ">
                                <label for="textarea-counter">Short Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror"  id="short_description" rows="4" required name="excerpt"
                                              placeholder="Please short description">{{ old('excerpt') }}</textarea>
                                </fieldset>
                                @error('excerpt')
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="position-relative ">
                                <label for="textarea-counter">Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control @error('content') is-invalid @enderror"  id="description" rows="4" name="content" required placeholder="Please description">{{ old('content') }}</textarea>
                                </fieldset>
                                @error('content')
                                <div class="title-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror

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
                        <div id="seo_unlock" hidden class="card-content pr-2 pl-2 pb-2">
                            <div class="form-group">
                                <div class="controls">
                                    <label>Meta Tag</label>
                                    <input type="text" clasclass="form-control @error('meta_tags') is-invalid @enderror" value="{{ old('meta_tags') }}" name="meta_tags" placeholder="Meta Tag" >
                                </div>
                                @error('meta_tags')
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="position-relative ">
                                <label for="textarea-counter">Meta Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control @error('meta_description') is-invalid @enderror"  id="meta_description" rows="4" name="meta_description"
                                              placeholder="Please meta description">{{ old('meta_description') }}</textarea>
                                </fieldset>
                                @error('meta_description')
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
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
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <div class="pb-2">
                                <select class="form-control ui-select ui-select" id="status" name="status">
                                    <option value="publish">Published</option>
                                    <option value="draft">Draft</option>
                                    <option value="pending">Pending</option>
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
                                    <img src="@if(old('image')) {{url('/').old('image')}} @endif" alt="service image"  height="120px">
                                </div>
                                <div class="text-center">
                               <span class="input-group-btn text-center">
                                 <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                   <i class="fa fa-picture-o"></i>
                                     Choose
                                 </a>
                               </span>
                                    <input id="thumbnail" hidden type="text" name="image" {{old('image')}}>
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
                                <input type="checkbox" class="custom-control-input " name="feature" @if (old('feature')) checked @endif id="feature">
                                <label class="custom-control-label " for="feature">
                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Category</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <select class="form-control select2" id="category_id" name="blog_categories_id">
                                <option value="">Select Blog Category</option>
                                @foreach($blog_category as $key => $value  )
                                    <option value="{{$key}}" @if (old('blog_categories_id')) selected @endif>{{$value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> TAGs</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <fieldset>
                                <div class="form-group">
                                    <input class="form-control @error('blog_tags') is-invalid @enderror" value="{{ old('blog_tags') }}" name="blog_tags" type="text">
                                    {{--<div class="edit-on-delete form-control pt-1" data-tags-input-name="edit-on-delete" id="tagBox" ></div>--}}
                                </div>
                            </fieldset>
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
    {{--<script src="{{asset('backend/vendors/js/tag/tagging.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tag/tagging.min.js')}}"></script>--}}
    <script src="{{asset('backend/vendors/js/tag/jquery.caret.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tag/jquery.tag-editor.min.js')}}"></script>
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
        CKEDITOR.replace('description', options);
        /*CKEDITOR.replace('meta_description', options);*/
        var options = {};

        {{--@if ($post->exists)
            options = {
            initialTags: {!! $post->tags_list !!}
        };
        @endif--}}

        $('input[name=blog_tags]').tagEditor(options);
    </script>

@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/forms/select/form-select2.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    <script>

        $(document).ready(function () {
            $(document).on('click', '#edit_seo', function (e) {
                e.preventDefault();
                $('#seo_unlock').removeAttr('hidden');
            });
        });

        $("#title").keyup(function(){
            $("#slug").val($(this).val().toLowerCase().replace(/[^a-zA-Z0-9]+/g,'-'));
            $("#meta_tags").val($(this).val().replace(/[^a-zA-Z0-9!@#$%^&*(){}":'//.,?+_]+/g,';'));
        });

        $("#short_description").keyup(function(){
            $("#meta_description").val($(this).val());
        });

        $('#lfm').filemanager('image');
    </script>

@endsection
