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
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tag/jquery.tag-editor.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">
@endsection
@section('content')

    <!-- Widgets Advance start -->
    <section id="widgets-advance">
        <form  action="{{route('admin.price.update',$price_plan->id)}}" id="edit_modal_form" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="{{$price_plan->id}}">
            <div class="row">
                <label>Name<sup class="text-danger">*</sup></label>
                <div class="col-sm-6 position-relative ">
                    <input type="text" id="edit_service_title" name="service_title" value="{{$price_plan->service_title}}" required autocomplete="service_title" class="form-control"
                           placeholder="Ex:Lab Services">
                </div>
                <div class="col-sm-3 custom-control custom-switch mr-2 mb-1">
                    <p class="mb-0">{{__('Status Publish/Unpublished')}}</p>
                    <input type="checkbox" class="custom-control-input" name="status" @if ($price_plan->status=='on') checked @endif id="edit_status">
                    <label class="custom-control-label " for="status">
                        <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                        <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                    </label>
                </div>

                <div class="col-sm-2 custom-control custom-switch mr-2 mb-1">
                    <p class="mb-0">{{__('Feature On/Off')}}</p>
                    <input type="checkbox" class="custom-control-input" name="feature" @if ($price_plan->feature=='on') checked @endif id="edit_feature">
                    <label class="custom-control-label" for="feature">
                        <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                        <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                    </label>
                </div>

                <div class="row col-sm-12">
                    <div class="col-sm-4">
                        <label>Basic Title<sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control form-control-sm" name="basic_title" value="{{$title->basic_title}}"  placeholder="Title" required
                               data-validation-required-message="This name field is required">
                    </div>
                    <div class="col-sm-4">
                        <label>Premium Title<sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control form-control-sm" name="premium_title" value="{{$title->premium_title}}" placeholder="Title" required
                               data-validation-required-message="This name field is required">
                    </div>
                    <div class="col-sm-4">
                        <label>Business Title<sup class="text-danger">*</sup></label>
                        <input type="text" class="form-control form-control-sm" name="business_title" value="{{$title->business_title}}"   placeholder="Title" required
                               data-validation-required-message="This name field is required">
                    </div>
                </div>
                <div class="row col-sm-12">
                    <div class="col-sm-4">
                        <label>Basic Note<sup class="text-danger">*</sup></label>

                        <fieldset class="form-label-group">
                            <textarea class="form-control " required  rows="2" name="basic_note" title="Basic Note" placeholder="Please enter Note">{{$note->basic_note}}</textarea>
                        </fieldset>
                    </div>
                    <div class="col-sm-4">
                        <label>Premium Note<sup class="text-danger">*</sup></label>
                        <fieldset class="form-label-group">
                            <textarea class="form-control " required rows="2" name="premium_note" title="Premium Note" placeholder="Please enter Note">{{$note->premium_note}}</textarea>
                        </fieldset>
                    </div>
                    <div class="col-sm-4">
                        <label>Business Note<sup class="text-danger">*</sup></label>
                        <fieldset class="form-label-group">
                            <textarea class="form-control " rows="2" required name="business_note" title="Business Note" placeholder="Please enter Note">{{$note->business_note}}</textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="row col-sm-12">
                    <label for="price">Price <sup class="text-danger">*</sup></label>
                    <div class="row col-sm-4">
                        <div class="col-sm-6">
                            <label>Basic Monthly</label>
                            <input type="numeric" step="0.00" class="form-control form-control-sm" name="basic_monthly" value="{{$price->basic_monthly}}"  placeholder="Price" required
                                   data-validation-required-message="This name field is required">
                        </div>

                        <div class="col-sm-6">
                            <label>Basic Yearly</label>
                            <input type="numeric" step="0.00" class="form-control form-control-sm" name="basic_yearly" value="{{$price->basic_yearly}}"  placeholder="Title" required
                                   data-validation-required-message="This name field is required">
                        </div>
                    </div>
                    <div class="row col-sm-4">
                        <div class="col-sm-6">
                            <label>Prem Monthly</label>
                            <input type="numeric" step="0.00" class="form-control form-control-sm" name="premium_monthly" value="{{$price->premium_monthly}}"  placeholder="Title" required
                                   data-validation-required-message="This name field is required">
                        </div>

                        <div class="col-sm-6">
                            <label>Prem Yearly</label>
                            <input type="numeric" step="0.00" class="form-control form-control-sm" name="premium_yearly" value="{{$price->premium_yearly}}"  placeholder="Title" required
                                   data-validation-required-message="This name field is required">
                        </div>
                    </div>
                    <div class="row col-sm-4">
                        <div class="col-sm-6">
                            <label>Busin Monthly</label>
                            <input type="numeric" step="0.00" class="form-control form-control-sm" name="business_monthly" value="{{$price->business_monthly}}"  placeholder="Price" required
                                   data-validation-required-message="This name field is required">
                        </div>

                        <div class="col-sm-6">
                            <label>Busin Yearly</label>
                            <input type="numeric" step="0.00" class="form-control form-control-sm" name="business_yearly" value="{{$price->business_yearly}}" placeholder="Price" required
                                   data-validation-required-message="This name field is required">
                        </div>
                    </div>
                </div>
                <div class="col-12 form repeater-default">
                    <div data-repeater-list="information">
                        <label class="p-1">Compare Information</label>
                        <div class="row">
                            <div class="col-md-4 col-sm-4 form-group">
                                <label>Basic</label>
                            </div>
                            <div class="col-md-4 col-sm-4 form-group">
                                <label>Permium</label>
                            </div>
                            <div class="col-md-4 col-sm-4 form-group">
                                <label>Business</label>
                            </div>
                        </div>
                        @foreach ($info as $data)
                        <div data-repeater-item>
                            <div class="row  justify-content-between">
                                <div class="col-md-3 col-sm-3 form-group">
                                    <input type="text" class="form-control form-control-sm" title="Basic Info" value="{{$data->basic_info}}" placeholder="Basic Info" name="basic_info" >
                                </div>
                                <div class="col-md-4 col-sm-4 form-group">
                                    <input type="text" class="form-control form-control-sm" title="Premium Info" value="{{$data->premium_info}}" placeholder="Premium Info" name="premium_info" >
                                </div>
                                <div class="col-md-4 col-sm-4 form-group">
                                    <input type="text" class="form-control form-control-sm" title="Business Info"  value="{{$data->premium_info}}" placeholder="Business Info" name="business_info" >
                                </div>

                                <div class="col-md-1 col-sm-12  form-group d-flex">
                                    <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                    <div class="form-group pt-1">
                        <div class="col">
                            <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                Add </button>
                        </div>
                    </div>
                </div>

            </div>
            <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Save')}}</button>
        </form>
    </section>

@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/forms/select/select2.full.min.js')}}"></script>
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
        CKEDITOR.replace('description', options);var options = {};

        @if (isset($blog))
            options = {
            initialTags: {!! $blog->tags->pluck('name') !!}
        };
        @endif

        $('input[name=blog_tags]').tagEditor(options);
    </script>

@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>

    <script>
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
