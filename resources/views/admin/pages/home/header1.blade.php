@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Page Header Setting')

{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" href="{{asset('backend/css/nexe/dropzone.css')}}">
    <link rel="stylesheet" href="{{asset('backend/css/nexe/media-uploader.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">

@endsection

@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <h4 class="header-title">{{__('All Header Slider')}}</h4>
                            <div class="col-md-6">
                                <div class="form-inline">
                                    <fieldset class="form-group">
                                    <select data-placeholder="Select a state..." class="custom-select " name="bulk_option" id="bulk_option">
                                            <option  selected >{{{__('Bulk Action')}}}</option>
                                            <option value="delete" data-icon="bx bx-trash" >{{{__('Delete')}}}</option>
                                    </select>
                                    </fieldset>
                                    <button class="btn btn-primary ml-1 " id="bulk_delete_btn">{{__('Apply')}}</button>
                                    <button type="button" class="btn btn-primary glow add_btn ml-2" data-backdrop="static" data-keyboard="false"
                                            data-toggle="modal" data-target="#header_slider_item_add_modal">
                                        Create Slidder
                                    </button>
                                </div>
                            </div>

                            <div class="tab-content margin-top-40" id="myTabContent">
                                <div class="table-wrap table-responsive">
                                    <table class="table table-default">
                                        <thead>
                                        <th class="no-sort">
                                            <div class="mark-all-checkbox">
                                                <input type="checkbox" class="all-checkbox">
                                            </div>
                                        </th>
                                        <th>{{__('ID')}}</th>
                                        <th>{{__('Image')}}</th>
                                        <th>{{__('Title')}}</th>
                                        <th>{{__('Description')}}</th>
                                        <th>{{__('Action')}}</th>
                                        </thead>
                                        <tbody>
                                        @foreach($all_header_slider as $data)
                                            @php $img_url =''; @endphp
                                            <tr>
                                                <td>
                                                    <div class="bulk-checkbox-wrapper">
                                                        <input type="checkbox" class="bulk-checkbox"
                                                               name="bulk_delete[]" value="{{$data->id}}">
                                                    </div>
                                                </td>
                                                <td>{{$data->id}}</td>
                                                <td>
                                                    @php
                                                        $header_bg_img = get_attachment_image_by_id($data->image,null,true);
                                                        $img_url = '';
                                                    @endphp
                                                    @if (!empty($header_bg_img))
                                                        <div class="attachment-preview">
                                                            <div class="thumbnail">
                                                                <div class="centered">
                                                                    <img class="avatar user-thumb"
                                                                         src="{{$header_bg_img['img_url']}}" alt="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @php  $img_url = $header_bg_img['img_url']; @endphp
                                                    @endif
                                                </td>
                                                <td>{{$data->title}}</td>
                                                <td>{{$data->description}}</td>
                                                <td>
                                                    <a tabindex="0" class="btn btn-lg btn-danger btn-sm mb-3 mr-1"
                                                       role="button"
                                                       data-toggle="popover"
                                                       data-trigger="focus"
                                                       data-html="true"
                                                       title=""
                                                       data-content="
                                               <h6>{{__('Are you sure to delete this header slider item?')}}</h6>
                                               <form method='post' action='{{route('admin.header.delete',$data->id)}}'>
                                               <input type='hidden' name='_token' value='{{csrf_token()}}'>
                                               <br>
                                                <input type='submit' class='btn btn-danger btn-sm' value='{{__('Yes, Please')}}'>
                                                </form>
                                                ">
                                                        <i class="bx bx-trash"></i>
                                                    </a>
                                                    <a href="#"
                                                       data-toggle="modal"
                                                       data-target="#header_slider_item_edit_modal"
                                                       class="btn btn-lg btn-primary btn-sm mb-3 mr-1 header_slider_edit_btn"
                                                       data-id="{{$data->id}}"
                                                       data-title="{{$data->title}}"
                                                       data-subtitle="{{$data->subtitle}}"
                                                       data-imageid="{{$data->image}}"
                                                       data-image="{{$img_url}}"
                                                       data-description="{{$data->description}}"
                                                       data-btn_01_status="{{$data->btn_01_status}}"
                                                       data-btn_01_text="{{$data->btn_01_text}}"
                                                       data-btn_01_url="{{$data->btn_01_url}}"
                                                       data-video_btn_status="{{$data->video_btn_status}}"
                                                       data-video_btn_text="{{$data->video_btn_text}}"
                                                       data-video_btn_url="{{$data->video_btn_url}}"
                                                    >
                                                        <i class="bx bx-edit-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Vertical form layout section end -->
    <div class="modal fade text-left" id="header_slider_item_add_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
         aria-hidden="true">
        <div class="modal-lg modal-dialog modal-dialog-centered modal-dialog-scrollable " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">{{__('Create Header Slider')}}</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.header')}}" id="header_slider_add_modal_form" method="post"
                          enctype="multipart/form-data">
                        @csrf
                        <label for="add_title">{{__('Title')}}</label>
                        <div class="position-relative ">
                            <input type="text"  required class="form-control" id="add_title" name="title"
                                   placeholder="{{__('Title')}}">
                        </div>

                        <label for="add_subtitle">{{__('Subtitle')}} </label>
                        <div class="position-relative ">
                            <input type="text"  required class="form-control" id="add_subtitle" name="subtitle" placeholder="{{__('Subtitle')}}">
                        </div>

                        <label for="add_description">{{__('Description')}}</label>
                        <fieldset class="form-label-group mb-0">
                            <textarea data-length=256 class="form-control char-textarea"  rows="3" id="add_description" name="description"
                                      placeholder="{{__('Description')}}"></textarea>
                        </fieldset>
                        <small class="counter-value float-right">
                            <span class="char-count">0</span> / 256 </small>


                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">Button Show/Hide</p>
                            <input type="checkbox" class="custom-control-input" name="btn_01_status" checked id="add_btn_01_status">
                            <label class="custom-control-label" for="add_btn_01_status">
                                <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                            </label>
                        </div>

                        <label for="add_btn_01_text">{{__('Button Text')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="add_btn_01_text" name="btn_01_text"
                                   placeholder="{{__('Button Text')}}">
                        </div>

                        <label for="add_btn_01_url">{{__('Button URL')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="add_btn_01_url" name="btn_01_url"
                                   placeholder="{{__('Button URL')}}">
                        </div>

                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">{{__('Video Button Show/Hide')}}</p>
                            <input type="checkbox" class="custom-control-input" name="video_btn_status"  id="add_video_btn_status">
                            <label class="custom-control-label" for="add_video_btn_status"  >
                                <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                            </label>
                        </div>

                        <label for="add_video_btn_text">{{__('Video Button Text')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="add_video_btn_text" name="video_btn_text"
                                   placeholder="{{__('Video Button Text')}}">
                        </div>

                        <label for="add_video_btn_url">{{__('Video Button URL')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="add_video_btn_url" name="video_btn_url"
                                   placeholder="{{__('Video URL')}}">
                        </div>

                        <div class="form-group">
                            <div class="media-upload-btn-wrapper">
                                <div class="img-wrap"></div>
                                <input type="hidden" id="add_image" name="image" value="">
                                <button type="button" class="btn btn-primary media_upload_form_btn" data-backdrop="static"
                                        data-btntitle="Select Slider Background"
                                        data-modaltitle="Upload Slider Background"
                                        data-imgid="{{auth()->user()->image}}"
                                        data-toggle="modal"
                                        data-target="#media_upload_modal">
                                    {{__('Upload Image')}}
                                </button>
                            </div>
                            <small>{{__('recommended image size is 1920x900 pixel')}}</small>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Save')}}</button>
                    </form>
                </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="header_slider_item_edit_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
         aria-hidden="true">
        <div class="modal-lg modal-dialog modal-dialog-centered modal-dialog-scrollable " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Edit Header Slider</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.header.update')}}" id="header_slider_edit_modal_form" method="post"
                          enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="header_slider_id" value="">

                        <label for="edit_title">{{__('Title')}}</label>
                        <div class="position-relative ">
                            <input type="text"  required class="form-control" id="edit_title" name="title"
                                   placeholder="{{__('Title')}}">
                        </div>

                        <label for="edit_subtitle">{{__('Subtitle')}} </label>
                        <div class="position-relative ">
                            <input type="text"  required class="form-control" id="edit_subtitle" name="subtitle" placeholder="{{__('Subtitle')}}">
                        </div>

                        <label for="edit_description">{{__('Description')}}</label>
                        <fieldset class="form-label-group mb-0">
                            <textarea data-length=256 class="form-control char-textarea"  rows="3" id="edit_description" name="description"
                                      placeholder="{{__('Description')}}"></textarea>
                        </fieldset>
                        <small class="counter-value float-right">
                            <span class="char-count">0</span> / 256 </small>


                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">{{__('Video Button Show/Hide')}}</p>
                            <input type="checkbox" class="custom-control-input" name="btn_01_status" checked id="edit_btn_01_status">
                            <label class="custom-control-label" for="edit_btn_01_status">
                                <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                            </label>
                        </div>

                        <label for="edit_btn_01_text">{{__('Button Text')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="edit_btn_01_text" name="btn_01_text"
                                   placeholder="{{__('Button Text')}}">
                        </div>

                        <label for="edit_btn_01_url">{{__('Button URL')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="edit_btn_01_url" name="btn_01_url"
                                   placeholder="{{__('Button URL')}}">
                        </div>

                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">{{__('Video Button Show/Hide')}}</p>
                            <input type="checkbox" class="custom-control-input" name="video_btn_status"  id="edit_video_btn_status">
                            <label class="custom-control-label" for="edit_video_btn_status"  >
                                <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                            </label>
                        </div>

                        <label for="edit_video_btn_text">{{__('Video Button Text')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="edit_video_btn_text" name="video_btn_text"
                                   placeholder="{{__('Video Button Text')}}">
                        </div>

                        <label for="edit_video_btn_url">{{__('Video Button URL')}}</label>
                        <div class="position-relative ">
                            <input type="text"   class="form-control" id="edit_video_btn_url" name="video_btn_url"
                                   placeholder="{{__('Video URL')}}">
                        </div>

                        <div class="form-group">
                            <div class="media-upload-btn-wrapper">
                                <div class="img-wrap"></div>
                                <input type="hidden" id="edit_image" name="image" value="">
                                <button type="button" class="btn btn-primary media_upload_form_btn" data-backdrop="static"
                                        data-btntitle="Select Slider Background"
                                        data-modaltitle="Upload Slider Background"
                                        data-imgid="{{auth()->user()->image}}" data-toggle="modal"
                                        data-target="#media_upload_modal">
                                    {{__('Upload Image')}}
                                </button>
                            </div>
                            <small>{{__('recommended image size is 1920x900 pixel')}}</small>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Save')}}</button>
                    </form>
                </div>
                </form>
            </div>
        </div>
    </div>
    @include('admin.partials.media-upload.media-upload-markup')
@endsection

<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/nexe/dropzone.js')}}"></script>
    @include('admin.partials.media-upload.media-js')
    <script>
        $(document).ready(function () {

            $(document).on('click', '#bulk_delete_btn', function (e) {
                e.preventDefault();

                var bulkOption = $('#bulk_option').val();
                var allCheckbox = $('.bulk-checkbox:checked');
                var allIds = [];
                allCheckbox.each(function (index, value) {
                    allIds.push($(this).val());
                });
                if (allIds != '' && bulkOption == 'delete') {
                    $(this).text('{{__('Deleting...')}}');
                    $.ajax({
                        'type': "POST",
                        'url': "{{route('admin.header.bulk.action')}}",
                        'data': {
                            _token: "{{csrf_token()}}",
                            ids: allIds
                        },
                        success: function (data) {
                            location.reload();
                        }
                    });
                }

            });

            $('.all-checkbox').on('change', function (e) {
                e.preventDefault();
                var value = $('.all-checkbox').is(':checked');
                var allChek = $(this).parent().parent().parent().parent().parent().find('.bulk-checkbox');
                //have write code here fr
                if (value == true) {
                    allChek.prop('checked', true);
                } else {
                    allChek.prop('checked', false);
                }
            });

            $(document).on('click', '.header_slider_edit_btn', function () {
                var el = $(this);
                var id = el.data('id');
                var action = el.data('action');
                var image = el.data('image');
                var imageid = el.data('imageid');
                var form = $('#header_slider_edit_modal_form');

                form.attr('action', action);
                form.find('#header_slider_id').val(id);
                form.find('#edit_subtitle').val(el.data('subtitle'));
                form.find('#edit_title').val(el.data('title'));
                form.find('#edit_description').val(el.data('description'));
                form.find('#edit_btn_01_text').val(el.data('btn_01_text'));
                form.find('#edit_btn_01_url').val(el.data('btn_01_url'));
                form.find('#edit_video_btn_text').val(el.data('video_btn_text'));
                form.find('#edit_video_btn_url').val(el.data('video_btn_url'));

                if (imageid != '') {
                    form.find('.media-upload-btn-wrapper .img-wrap').html('<div class="attachment-preview">' +
                        '<div class="thumbnail">' +
                        '<div class="centered">' +
                        '<img class="avatar user-thumb" ' +
                        'src="' + image + '" > ' +
                        '</div>' +
                        '</div>' +
                        '</div>');
                    form.find('.media-upload-btn-wrapper input').val(imageid);
                    form.find('.media-upload-btn-wrapper .media_upload_form_btn').text('Change Image');
                }

                if (el.data('btn_01_status') == 'on') {
                    $('#edit_btn_01_status').prop('checked', true);
                } else {
                    $('#edit_btn_01_status').prop('checked', false);
                }
                if (el.data('video_btn_status') == 'on') {
                    console.log(el.data('video_btn_status'))
                    $('#edit_video_btn_status').prop('checked', true);
                } else {
                    $('#edit_video_btn_status').prop('checked', false);
                }
            });
        });
    </script>
    <!-- Start datatable js -->
    {{--<script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    <script src="//cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="//cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="//cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script src="//cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>--}}

    <script src="{{asset('backend/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.bootstrap4.min.js')}}"></script>

    {{--<script src="{{asset('backend/js/scripts/pages/page-permissions.js')}}"></script>--}}
    <script src="{{asset('backend/js/scripts/modal/components-modal.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/metisMenu.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/jquery.slimscroll.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/scripts.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>

    <script>
        $(document).ready(function () {
            $('.table-wrap > table').DataTable({
                    "order": [[1, "desc"]],
                    'columnDefs': [{'targets': 'no-sort', 'orderable': false}]
                },
            );
        });
    </script>
@endsection
<!-- END: Page JS-->
