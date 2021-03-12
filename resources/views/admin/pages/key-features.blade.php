@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Form Layout')

{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/datatables.min.css')}}">

    {{--<link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">--}}
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">

@endsection

@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">{{__('Key Features Items')}}</h4>
                        <div class="col-md-6">
                            <div class="form-inline">
                                <fieldset class="form-group">
                                    <select data-placeholder="Select a state..." class="custom-select " name="bulk_option" id="bulk_option">
                                        <option  selected >{{{__('Bulk Action')}}}</option>
                                        <option value="delete" data-icon="bx bx-trash" >{{{__('Delete')}}}</option>
                                    </select>
                                </fieldset>
                                <button class="btn btn-primary ml-1 " id="bulk_delete_btn">{{__('Apply')}}</button>
                                <button type="button" class="btn btn-primary glow key_features_add_btn ml-2" data-backdrop="static" data-keyboard="false"
                                        data-toggle="modal" data-target="#key_features_item_edit_modal">
                                    Create Key Features
                                </button>
                            </div>
                        </div>

                        <div class="table-wrap table-responsive">
                            <table class="table table-default">
                                <thead>
                                <th class="no-sort">
                                    <div class="mark-all-checkbox">
                                        <input type="checkbox" class="all-checkbox">
                                    </div>
                                </th>
                                <th>{{__('ID')}}</th>
                                <th>{{__('Icon')}}</th>
                                <th>{{__('Title')}}</th>
                                <th>{{__('Descriptions')}}</th>
                                <th>{{__('Action')}}</th>
                                </thead>
                                <tbody>
                                @foreach($all_key_features as $data)
                                    <tr>
                                        <td>
                                            <div class="bulk-checkbox-wrapper">
                                                <input type="checkbox" class="bulk-checkbox" name="bulk_delete[]" value="{{$data->id}}">
                                            </div>
                                        </td>
                                        <td>{{$data->id}}</td>
                                        <td>{{$data->icon}}{{--<i style="font-size:40px;" class="{{$data->icon}}"></i>--}}</td>
                                        <td>{{$data->title}}</td>
                                        <td>{{$data->description}}</td>
                                        <td>

                                            <a tabindex="0" class="mb-3 mr-1"
                                               role="button"
                                               data-toggle="popover"
                                               data-trigger="focus"
                                               data-html="true"
                                               title=""
                                               data-content="
                                                           <h6>{{__('Are you sure to delete this key features item ?')}}</h6>
                                                           <form method='post' action='{{route('admin.keyfeatures.delete',$data->id)}}'>
                                                           <input type='hidden' name='_token' value='{{csrf_token()}}'>
                                                           <br>
                                                            <input type='submit' class='btn btn-danger btn-sm' value='{{__('Yes, Please')}}'>
                                                            </form>
                                                       ">
                                                <i class="bx bx-trash"></i>
                                            </a>
                                            <a href="#"
                                               data-toggle="modal"
                                               data-target="#key_features_item_edit_modal"
                                               class=" mb-3 mr-1 key_features_edit_btn"
                                               data-id="{{$data->id}}"
                                               data-title="{{$data->title}}"
                                               data-description="{{$data->description}}"
                                               data-icon="{{$data->icon}}"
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

    <div class="modal fade" id="key_features_item_edit_modal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="change_header_text">{{__('Edit Key Feature Item')}}</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
                </div>
                <form action="{{route('admin.keyfeatures.update')}}" id="key_featrues_edit_modal_form"  method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        @csrf
                        <input type="hidden" name="id" id="key_features_id" value="">
                        <div class="form-group">
                            <label for="edit_title">{{__('Title')}}</label>
                            <input type="text" class="form-control"  id="edit_title" name="title" placeholder="{{__('Title')}}">
                        </div>
                        <div class="form-group">
                            <label for="edit_title">{{__('Description')}}</label>
                            <input type="text" class="form-control"  id="edit_description" name="description" placeholder="{{__('Description')}}">
                        </div>
                        <div class="form-group">
                            <label for="edit_title">{{__('Icon')}}</label>
                            <input type="text" class="form-control"  id="edit_icon" name="icon" placeholder="{{__('Icon')}}">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{__('Close')}}</button>
                        <button type="submit" class="btn btn-primary">{{__('Save Changes')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

<!-- BEGIN: Page JS-->
@section('page-scripts')

    <script src="{{asset('backend/js/scripts/nexe/bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/metisMenu.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/jquery.slimscroll.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/scripts.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>

    <script>
        $(document).ready(function () {

            $(document).on('click','#bulk_delete_btn',function (e) {
                e.preventDefault();

                var bulkOption = $('#bulk_option').val();
                var allCheckbox =  $('.bulk-checkbox:checked');
                var allIds = [];
                allCheckbox.each(function(index,value){
                    allIds.push($(this).val());
                });
                if(allIds != '' && bulkOption == 'delete'){
                    $(this).text('{{__('Deleting...')}}');
                    $.ajax({
                        'type' : "POST",
                        'url' : "{{route('admin.keyfeatures.bulk.action')}}",
                        'data' : {
                            _token: "{{csrf_token()}}",
                            ids: allIds
                        },
                        success:function (data) {
                            location.reload();
                        }
                    });
                }

            });

            $('.all-checkbox').on('change',function (e) {
                e.preventDefault();
                var value = $('.all-checkbox').is(':checked');
                var allChek = $(this).parent().parent().parent().parent().parent().find('.bulk-checkbox');
                //have write code here fr
                if( value == true){
                    allChek.prop('checked',true);
                }else{
                    allChek.prop('checked',false);
                }
            });

            $(document).on('click','.key_features_edit_btn',function(){
                change_header_text.innerText = "Edit Key Feature Item";
                var el = $(this);
                var id = el.data('id');
                var title = el.data('title');
                var description = el.data('description');
                var icon = el.data('icon');
                var form = $('#key_featrues_edit_modal_form');

                form.find('#key_features_id').val(id);
                form.find('#edit_title').val(title);
                form.find('#edit_description').val(description);
                form.find('#edit_icon').val(icon);
            });

            $(document).on('click','.key_features_add_btn',function(e){
                e.preventDefault();
                change_header_text.innerText = "Add Key Feature Item";
                var form = $('#key_featrues_edit_modal_form');
                form.find('#key_features_id').val('');
                form.find('#edit_title').val('');
                form.find('#edit_description').val('');
                form.find('#edit_icon').val('');
            });
        });
    </script>

@endsection
<!-- END: Page JS-->
