@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Doctor Profile Create')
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
        <form action="{{route('admin.doctor_list.update',$doctor->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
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
                                    <label>Doctor's Name</label>
                                    <input type="text" id="name" class="form-control" name="name" value="{{$doctor->name}}" placeholder="Name" required
                                           data-validation-required-message="This name field is required">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="controls">
                                    <label>Designation</label>
                                    <input type="text" id="designation" class="form-control" name="designation" value="{{$doctor->designation}}" placeholder="designation"  data-validation-required-message="This slug field is required">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="controls form-inline">
                                    <label>Gender</label>
                                    <div class="form-group pl-1">
                                        <select required name="gender" id="gender" class="form-control form-control-sm">
                                            <option value="">Please select gender</option>
                                            <option value="male" @if ($doctor->gender=='male') selected @endif>Male</option>
                                            <option value="female" @if ($doctor->gender=='female') selected @endif>Female</option>
                                            <option value="other" @if ($doctor->gender=='other') selected @endif>>Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <label for="list">Degree </label>
                            <div class="form repeater-default">
                                <div data-repeater-list="degree">
                                    @if (is_null($doctor->degree))
                                        <div data-repeater-item>
                                            <div class="row justify-content-between">
                                                <div class="col-md-2 col-sm-12 form-group">
                                                    <select required name="name" id="name" class="form-control form-control-sm">
                                                        @foreach($degrees as $deg)
                                                            <option value="{{$deg}}" >{{$deg}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4 col-sm-12 form-group">
                                                    <input type="text" class="form-control form-control-sm" id="field" name="field" placeholder="Field" >
                                                </div>
                                                <div class="col-md-4 col-sm-12 form-group">
                                                    <input type="text" class="form-control form-control-sm" id="where" name="where" placeholder="Degree From" >
                                                </div>
                                                <div class="col-md-2 col-sm-12 form-group d-flex">
                                                    <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                    @foreach (json_decode($doctor->degree) as $item)
                                            <div data-repeater-item>
                                                <div class="row justify-content-between">
                                                    <div class="col-md-2 col-sm-12 form-group">
                                                        <select required name="name" id="name" class="form-control form-control-sm">
                                                            @foreach($degrees as $deg)
                                                                <option value="{{$deg}}" @if ($item->name==$deg) selected @endif >{{$deg}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 col-sm-12 form-group">
                                                        <input type="text" class="form-control form-control-sm" id="field" name="field" value="{{$item->field}}" placeholder="Field" >
                                                    </div>
                                                    <div class="col-md-4 col-sm-12 form-group">
                                                        <input type="text" class="form-control form-control-sm" id="where" name="where" value="{{$item->where}}" placeholder="Degree From" >
                                                    </div>
                                                    <div class="col-md-2 col-sm-12 form-group d-flex">
                                                        <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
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
                                        <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                            Add </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="controls">
                                    <label>Office</label>
                                    <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="office" rows="2" required name="office"
                                              placeholder="Please Office Name and Address">{{$doctor->office}}</textarea>
                                    </fieldset>
                                </div>
                            </div>

                            <label for="list">Social Media and Contact </label>
                            <div class="form repeater-default">
                                <div data-repeater-list="social">
                                    @if (is_null($doctor->social_media))
                                        <div data-repeater-item>
                                            <div class="row justify-content-between">
                                                <div class="col-md-2 col-sm-12 form-group">
                                                    <select required name="key" id="key" class="form-control form-control-sm">
                                                        <option value="Mobile">Mobile</option>
                                                        <option value="Email">Email</option>
                                                        <option value="Facebook">Facebook</option>
                                                        <option value="Twitter">Twitter</option>
                                                        <option value="Linkedin">Linkedin</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-7 col-sm-12 form-group">
                                                    <input type="text" class="form-control form-control-sm" id="value" name="value" >
                                                </div>
                                                <div class="col-md-3 col-sm-12 form-group d-flex">
                                                    <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        @foreach (json_decode($doctor->social_media) as $item =>$value)
                                            <div data-repeater-item>
                                                <div class="row justify-content-between">
                                                    <div class="col-md-2 col-sm-12 form-group">
                                                        <select required name="key" id="key" class="form-control form-control-sm">
                                                            <option value="Mobile" @if ($item=='Mobile') selected @endif>Mobile</option>
                                                            <option value="Email" @if ($item=='Email') selected @endif>Email</option>
                                                            <option value="Facebook" @if ($item=='Facebook') selected @endif>Facebook</option>
                                                            <option value="Twitter" @if ($item=='Twitter') selected @endif>Twitter</option>
                                                            <option value="Linkedin" @if ($item=='Linkedin') selected @endif>Linkedin</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-7 col-sm-12 form-group">
                                                        <input type="text" class="form-control form-control-sm" id="value" value="{{$value}}" name="value" >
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
                                <div class="form-group">
                                    <div class="col p-0">
                                        <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                            Add </button>
                                    </div>
                                </div>
                            </div>

                            <label for="list">Schedule </label>
                            <div class="form repeater-default">
                                <div data-repeater-list="schedule">
                                    @if (is_null($doctor->schedule))
                                        <div data-repeater-item>
                                            <div class="row justify-content-between">
                                                <div class="col-md-4 col-sm-12 form-group">
                                                    <select required name="key" id="key" class="form-control form-control-sm">
                                                        <option value="saturday" >Saturday</option>
                                                        <option value="sunday">Sunday</option>
                                                        <option value="monday">Monday</option>
                                                        <option value="tuesday">Tuesday</option>
                                                        <option value="wednesday">Wednesday</option>
                                                        <option value="thursday">Thursday</option>
                                                        <option value="friday">Friday</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-5 col-sm-12 form-group">
                                                    <input type="text" class="form-control form-control-sm" id="value" name="value" placeholder="Ex 4AM -8PM" >
                                                </div>
                                                <div class="col-md-3 col-sm-12 form-group d-flex">
                                                    <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        @foreach (json_decode($doctor->schedule) as $item =>$value)
                                            <div data-repeater-item>
                                                <div class="row justify-content-between">
                                                    <div class="col-md-4 col-sm-12 form-group">
                                                        <select required name="key" id="key" class="form-control form-control-sm">
                                                            <option value="saturday" @if ($item=='saturday') selected @endif>Saturday</option>
                                                            <option value="sunday" @if ($item=='sunday') selected @endif>Sunday</option>
                                                            <option value="monday" @if ($item=='monday') selected @endif>Monday</option>
                                                            <option value="tuesday" @if ($item=='tuesday') selected @endif>Tuesday</option>
                                                            <option value="wednesday" @if ($item=='wednesday') selected @endif>Wednesday</option>
                                                            <option value="thursday" @if ($item=='thursday') selected @endif>Thursday</option>
                                                            <option value="friday" @if ($item=='friday') selected @endif>Friday</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-5 col-sm-12 form-group">
                                                        <input type="text" class="form-control form-control-sm" id="value" name="value" value="{{$value}}" placeholder="Ex 4AM -8PM" >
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
                                <div class="form-group">
                                    <div class="col p-0">
                                        <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                            Add </button>
                                    </div>
                                </div>
                            </div>

                            <label>Service Image {{--<small><span>height=(1365px) width(1380px)</span></small>--}}</label>
                            <div class="position-relative">
                                <div id="service_holder" class="text-center p-1">
                                    @foreach(explode(',',$doctor->image) as $image)
                                        <img src="{{url('/').$image}}" alt="office image" height="120px" width="130px">
                                    @endforeach
                                </div>
                                <div class="text-center">
                                               <span class="input-group-btn text-center">
                                                     <a id="service-lfm" data-input="service_thumbnail"
                                                        data-preview="service_holder" class="btn btn-light-info">
                                                        Remove previous & Add New
                                                     </a>
                                                       <a id="service-add-lfm" data-input="service_add_thumbnail"
                                                          data-preview="service_holder" class="btn-light-secondary btn">
                                                         Add with Previous
                                                     </a>
                                                   </span>
                                    <input id="service_thumbnail" hidden type="text"  name="image" value="{{$doctor->image}}">
                                    <input id="service_add_thumbnail" hidden type="text"  name="image1">

                                </div>
                            </div>

                            <div class="position-relative ">
                                <label for="textarea-counter">Short Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="short_description" rows="4" required name="short_description"
                                              placeholder="Please short description">{{$doctor->short_description}}</textarea>
                                </fieldset>
                            </div>

                            <div class="position-relative ">
                                <label for="textarea-counter">Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="description" rows="4" name="description" required placeholder="Please description">{{$doctor->short_description}}</textarea>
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
                        <div id="seo_unlock" hidden class="card-content pr-2 pl-2 pb-2">
                            <div class="form-group">
                                <div class="controls">
                                    <label>Meta Tag</label>
                                    <input type="text" class="form-control" name="meta_tags" placeholder="Meta Tag" value="{{$doctor->meta_description}}" >
                                </div>
                            </div>
                            <div class="position-relative ">
                                <label for="textarea-counter">Meta Description</label>
                                <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="meta_description" rows="4" name="meta_description"
                                              placeholder="Please meta description">{{$doctor->meta_description}}</textarea>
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
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <div class="pb-2">
                                <select class="form-control ui-select ui-select" id="status" name="status">
                                    <option value="publish" @if ($doctor->status=='publish') selected @endif>Published</option>
                                    <option value="draft" @if ($doctor->status=='draft') selected @endif>Draft</option>
                                    <option value="pending" @if ($doctor->status=='pending') selected @endif>Pending</option>
                                </select>
                            </div>
                            <button type="submit" name="submit"  class="btn btn-info">
                                <i class="fa fa-save"></i> Save
                            </button>

                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center">Profile Image</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <div class="position-relative">
                                <div id="holder" class="text-center p-1">
                                    <img src="{{$doctor->thumb()}}" alt="blog image"  height="120px">
                                </div>
                                <div class="text-center">
                                   <span class="input-group-btn text-center">
                                     <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                       <i class="fa fa-picture-o"></i>
                                         Choose
                                     </a>
                                   </span>
                                        <input id="thumbnail" hidden type="text" name="profile_image" value="{{$doctor->profile_image}}">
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
                                <input type="checkbox" class="custom-control-input " @if ($doctor->feature=='on') checked @endif  name="feature" id="feature">
                                <label class="custom-control-label " for="feature">
                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Speciality</h4>
                        </div>
                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <select class="form-control select2" id="department_id" name="department_id">
                                <option value="">Select Speciality</option>
                                @foreach($department as $key => $value  )
                                    <option value="{{$key}}" @if ($doctor->department_id==$key) selected @endif>{{$value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card ">
                        <div class="card-header border-bottom">
                            <h4 class="card-title d-flex align-items-center"> Expertise Area</h4>
                        </div>

                        <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <fieldset>
                                <div class="form-group">
                                    <input class="form-control"  name="area_of_expertise" type="text" value="{{$doctor->area_of_expertise}}">
                                    {{--<div class="edit-on-delete form-control pt-1" data-tags-input-name="edit-on-delete" id="tagBox" ></div>--}}
                                </div>
                            </fieldset>
                        </div>

                       {{-- <div class="card-content pr-2 pl-2 pb-1 pt-1">
                            <select class="form-control select2" id="department_id" name="department_id">
                                <option value="">Select Expertise Area</option>
                                @foreach($department as $key => $value  )
                                    <option value="{{$key}}">{{$value}}</option>
                                @endforeach
                            </select>
                        </div>--}}

                    </div>

                </div>
            </div>
        </form>
    </section>

@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/forms/select/select2.full.min.js')}}"></script>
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
    </script>

@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/forms/select/form-select2.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tag/jquery.caret.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tag/jquery.tag-editor.min.js')}}"></script>

    <script>

        $(document).ready(function () {
            $(document).on('click', '#edit_seo', function (e) {
                e.preventDefault();
                $('#seo_unlock').removeAttr('hidden');
            });
        });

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

        var tags = {
            initialTags: {}
        };


        $('input[name=area_of_expertise]').tagEditor(tags);

        $("#title").keyup(function(){
            $("#slug").val($(this).val().toLowerCase().replace(/[^a-zA-Z0-9]+/g,'-'));
            $("#meta_tags").val($(this).val().replace(/[^a-zA-Z0-9!@#$%^&*(){}":'//.,?+_]+/g,';'));
        });

        $("#short_description").keyup(function(){
            $("#meta_description").val($(this).val());
        });

        $('#service-lfm').filemanager('image');
        $('#service-add-lfm').filemanager('image');
        $('#lfm').filemanager('image');
    </script>

@endsection
