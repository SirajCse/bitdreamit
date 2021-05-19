@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Our History')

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
                        <h4 class="card-title">All Static Page</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12 pt-2">
                                                    <ul class="nav nav-tabs" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" id="history-tab" data-toggle="tab"
                                                               href="#history" aria-controls="History Page" role="tab"
                                                               aria-selected="true">
                                                                {{--<i class="bx bxl-invision align-middle"></i>--}}
                                                                <span class="align-middle">Our History</span>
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
                                                        <div class="tab-pane active row" id="history" aria-labelledby="history-tab" role="tabpanel">
                                                            <form action="{{route('admin.static.history.update')}}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="form-group">
                                                                    <div class="controls">
                                                                        <label>History Page Header Title</label>
                                                                        <input type="text" class="form-control form-control-sm" name="title" value="{{$data_history->title}}" placeholder="Title" required
                                                                               data-validation-required-message="This name field is required">
                                                                    </div>
                                                                </div>

                                                                <div class="form-group">
                                                                    <div class="controls">
                                                                        <label>History Page Header Description</label>
                                                                        <fieldset class="form-label-group">
                                                                            <textarea class="form-control "
                                                                                      id="description" rows="4"
                                                                                      name="description"
                                                                                      title="Description"
                                                                                      placeholder="Please enter description">{{$data_history->description}}</textarea>
                                                                        </fieldset>
                                                                    </div>
                                                                </div>

                                                            <div class="form repeater-default">
                                                                <div data-repeater-list="history">

                                                                    @if (is_null($data_history->histories))
                                                                        <label>History Information</label>
                                                                        <div data-repeater-item>
                                                                            <div class="row justify-content-between">
                                                                                <div class="col-md-8 col-sm-12 form-group">
                                                                                    <input type="text" class="form-control form-control-sm" title="Title" id="title" placeholder="Title" name="title" >
                                                                                </div>
                                                                                <div class="col-md-4 col-sm-12 form-group">
                                                                                    <input type="text" class="form-control form-control-sm" title="Date" id="date" placeholder="Date" name="date" >
                                                                                </div>
                                                                                <div class="col-md-12 col-sm-12">
                                                                                    <fieldset class="form-label-group">
                                                                                    <textarea class="form-control "
                                                                                      id="description" rows="4"
                                                                                      name="description"
                                                                                      title="Description"
                                                                                      placeholder="Please enter description"></textarea>
                                                                                    </fieldset>
                                                                                </div>
                                                                                <div class="col-md-9 col-sm-12 form-group">
                                                                                    <input type="text" class="form-control form-control-sm " title="Image" id="image" placeholder="Image" name="image" >
                                                                                </div>
                                                                                <div class="col-md-3 col-sm-12 form-group d-flex">
                                                                                    <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                                                                        Delete
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        @foreach ($data_history->histories as $history)
                                                                            <label>History Information</label>
                                                                            <div data-repeater-item>
                                                                                <div class="row justify-content-between">
                                                                                    <div class="col-md-8 col-sm-12 form-group">
                                                                                        <input type="text" class="form-control form-control-sm" title="Title" id="title" placeholder="Title" name="title" value="{{$history->title}}">
                                                                                    </div>
                                                                                    <div class="col-md-4 col-sm-12 form-group">
                                                                                        <input type="text" class="form-control form-control-sm" title="Date" id="date" placeholder="Date" name="date" value="{{$history->date}}" >
                                                                                    </div>
                                                                                    <div class="col-md-12 col-sm-12">
                                                                                        <fieldset class="form-label-group">
                                                                                    <textarea class="form-control "
                                                                                              id="description" rows="4"
                                                                                              name="description"
                                                                                              title="Description"
                                                                                              placeholder="Please enter description">{{$history->description}}</textarea>
                                                                                        </fieldset>
                                                                                    </div>
                                                                                    <div class="col-md-9 col-sm-12 form-group">
                                                                                        <input type="text" class="form-control form-control-sm " title="Image" id="image" placeholder="Image" name="image" value="{{$history->image}}" >
                                                                                    </div>
                                                                                    <div class="col-md-3 col-sm-12 form-group d-flex">
                                                                                        <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                                                                            Delete
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </div>
                                                                <div class="form-group pt-1">
                                                                    <div class="col">
                                                                        <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                                                            Add </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                                <div class="col-12 d-flex justify-content-center mt-1">
                                                                    <button type="submit" class="btn btn-primary mr-1 mb-1 mt-1">Update History</button>
                                                                </div>
                                                            </form>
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
                                        </div>

                                </div>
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
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script>
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };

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
        CKEDITOR.replace('mission_description', options);
        CKEDITOR.replace('vision_description', options);
        CKEDITOR.replace('principle_description', options);
    </script>
@endsection
<!-- END: Page JS-->
