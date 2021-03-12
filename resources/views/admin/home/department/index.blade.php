@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Department List')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/responsive.dataTables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/rowReorder.dataTables.min.css')}}">
@endsection
{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('frontend/icons/style.css')}}">

@endsection
@section('content')
    <!-- users list start -->
    <section class="users-list-wrapper">
        <!-- create Role button-->
        <div class="invoice-create-btn mb-1">
            <button type="button" class="btn btn-primary glow add_btn" data-backdrop="static" data-keyboard="false"
                    data-toggle="modal" data-target="#inlineForm">
                Create Department
            </button>
        </div>

        <div class="categories-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- datatable start -->
                        <div class="table-responsive row">
                            <table id="categories-list-datatable" class="table">
                                <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Icon</th>
                                    <th>Department</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_department as $data)
                                    <tr>
                                        <td>{{$data->name}}</td>
                                        <td>{{$data->status}}</td>
                                        <td><div class="medical-tab-icon"><i class="{{$data->icon}}"></i></div></td>
                                        <td>{{$data->description}}</td>
                                        <td width="15%">{{$data->updated_at->diffForHumans()}}</td>
                                        <td width="2%" >

                                            <a href="#"
                                               data-action="{{route('admin.department.update',$data->id)}}"
                                               data-id="{{$data->id}}"
                                               data-name="{{$data->name}}"
                                               data-description="{{$data->description}}"
                                               data-slug="{{$data->slug}}"
                                               data-status="{{$data->status}}"
                                               data-icon="{{$data->icon}}"
                                               data-toggle="modal"
                                               data-backdrop="static"
                                               data-keyboard="false"
                                               data-target="#categoryEditForm"
                                               class="edit_btn"
                                            >
                                                <i class="bx bx-edit-alt"></i>
                                            </a>

                                            <a href="#"
                                               tabindex="0"
                                               data-id="{{$data->id}}"
                                               data-name="{{$data->name}}"
                                               data-content="
                                               <form method='post' action='{{route('admin.department.destroy',$data->id)}}' id='delete_last'>
                                               <input type='hidden' name='id' value='{{$data->id}}'>
                                               <input type='hidden' name='_token' value='{{csrf_token()}}'>
                                               <button type='button' class='btn btn-light-secondary' data-dismiss='modal'>
                                               <i class='bx bx-x d-block d-sm-none'></i>
                                               <span class='d-none d-sm-block'>Cancel</span>
                                               </button>
                                               <button type='submit' class='btn btn-primary ml-1'>
                                               <i class='bx bx-check d-block d-sm-none'></i>
                                               <span class='d-none d-sm-block'>Delete</span>
                                                </button>
                                                </form>
                                                "
                                               data-toggle="modal"
                                               data-backdrop="static"
                                               data-keyboard="false"
                                               data-target="#delete_btn"
                                               class="delete_btn" >
                                                <i class="bx bx-trash"></i>
                                            </a>

                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- datatable ends -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- users list ends -->

    <!--All form Modal -->
    <!--Disabled Backdrop Modal -->
    <div class="modal fade text-left" id="delete_btn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel4"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel4">Delete Department </h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>
                        Are you sure ? To delete " <b id="category_name"></b> " Department.
                    </h5>
                </div>
                <div class="modal-footer center text-center" id="delete_container">
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Create Department</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.department.store')}}" id="add_modal_form" method="post" enctype="multipart/form-data">
                        @csrf
                        <label>Name: </label>
                        <div class="position-relative ">
                            <input type="text" id="name" name="name" required autocomplete="name" class="form-control"
                                   placeholder="Ex:Lab Services">
                        </div>

                        <label>Icon: </label>
                        <div class="position-relative pb-1">
                            <input type="text" id="icon" name="icon" required autocomplete="icon" class="form-control"
                                   placeholder="Ex:icon-dental">
                        </div>

                        <div class="custom-control custom-switch mr-2 mb-1">
                            <label>{{__('Status Publish/Unpublished')}} </label>
                            <input type="checkbox" class="custom-control-input" name="status" id="status">
                            <label class="custom-control-label " for="status">
                                <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                            </label>
                        </div>

                        <div class="position-relative ">
                            <label for="textarea-counter">Description</label>
                            <fieldset class="form-label-group mb-0">
                                <textarea class="form-control " id="description" rows="4" required name="description" placeholder="Please Description"></textarea>
                            </fieldset>
                        </div>

                        <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Save')}}</button>
                    </form>
                </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="categoryEditForm" tabindex="-1" role="dialog" aria-hidden="true"
         aria-labelledby="myModalLabel33">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Department</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form  action="{{route('admin.department.update','id')}}" id="edit_modal_form" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" id="edit_category_id">

                        <label>Name: </label>
                        <div class="position-relative ">
                            <input type="text" id="edit_name" name="name" required autocomplete="name" class="form-control"
                                   placeholder="Ex:Lab Services">
                        </div>

                        <label>Icon: </label>
                        <div class="position-relative ">
                            <input type="text" id="edit_icon" name="icon" required autocomplete="icon" class="form-control"
                                   placeholder="Ex:icon-dental">
                        </div>

                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">{{__('Status Publish/Unpublished')}}</p>
                            <input type="checkbox" class="custom-control-input" name="status" id="edit_status">
                            <label class="custom-control-label " for="edit_status">
                                <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                            </label>
                        </div>

                        <div class="position-relative ">
                            <label for="textarea-counter">Description</label>
                            <fieldset class="form-label-group mb-0">
                                    <textarea class="form-control " id="edit_description" rows="4" required name="description" placeholder="Please Description"></textarea>
                            </fieldset>
                        </div>

                        <button type="submit" class="btn btn-primary text-center mt-1">{{__('Save')}}</button>
                    </form>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.bootstrap4.min.js')}}"></script>
@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/pages/page-service-category.js')}}"></script>
    <script src="{{asset('backend/js/scripts/modal/components-modal.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
    {{--<script src="{{asset('backend/vendors/js/tables/datatable/dataTables.select.min.js')}}"></script>--}}

    <script>
        $(document).ready(function () {
            $(document).on('click', '.edit_btn', function (e) {
                e.preventDefault();
                var form = $('#edit_modal_form');
                var el = $(this);
                form.attr('action',el.data('action'));
                form.find('#edit_category_id').val(el.data('id'));
                form.find('#edit_name').val(el.data('name'));
                form.find('#edit_icon').val(el.data('icon'));
                form.find('#edit_description').val(el.data('description'));
                if (el.data('status') == 'on')
                    form.find('#edit_status').attr('checked', 'checked');
            });
            /*$(document).on('click', '.add_btn', function (e) {
                e.preventDefault();
                var form = $('#edit_modal_form');
            });*/
            $(document).on('click', '.delete_btn', function (e) {
                e.preventDefault();
                var el = $(this);
                $('#category_name' ).replaceWith( '<b id="category_name">'+el.data('name')+'</b>' );
                $("#delete_last").remove();
                $("#delete_container").append(el.data('content'));

            });

        });

        $('#lfm').filemanager('image');
        $('#edit_lfm').filemanager('image');
    </script>

@endsection
