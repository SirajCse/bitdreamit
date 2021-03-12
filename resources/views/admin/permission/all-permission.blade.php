@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Users List')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/datatables.min.css')}}">
@endsection
{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">
@endsection
@section('content')
    <!-- users list start -->
    <section class="users-list-wrapper">
        <!-- create Role button-->
        <div class="invoice-create-btn mb-1">
            <button type="button" class="btn btn-primary glow add_btn" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target="#inlineForm">
                Create Permission
            </button>
        </div>

        <div class="users-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- datatable start -->
                        <div class="table-responsive">
                            <table id="permissions-list-datatable" class="table">
                                <thead>
                                <tr>
                                    <th>Permissions Name</th>
                                    <th>last activity</th>
                                    <th>edit</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_permission as $data)
                                    <tr>
                                        <td>{{$data->name}}</a></td>
                                        <td>{{$data->updated_at->diffForHumans()}}</td>
                                        <td>
                                            <a href="#"
                                               data-id="{{$data->id}}"
                                               data-name="{{$data->name}}"
                                               data-toggle="modal"
                                               data-target="#inlineForm"
                                               class="edit_btn"
                                            >
                                                <i class="bx bx-edit-alt"></i>
                                            </a>

                                            <a tabindex="0"  role="button"
                                               data-toggle="popover"
                                               data-trigger="focus"
                                               data-html="true"
                                               title="Are you sure to delete this permission?"
                                               data-content="
                                               <form method='post' action='{{route('admin.permission.delete',$data->id)}}'>
                                               <input type='hidden' name='id' value='{{$data->id}}'>
                                               <input type='hidden' name='_token' value='{{csrf_token()}}'>
                                               <div class='text-center'>
                                                <input type='submit' class='btn  btn-danger btn-sm' value='Yes, Delete'>
                                                </div>
                                                </form>
                                                " data-original-title="">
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
    <!--Permission form Modal -->
    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Create Permission</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form  action="{{route('admin.add.user.permission')}}" id="edit_modal_form" method="post">
                        @csrf
                        <input type="hidden" name="id" id="permission_id">
                        <label>Permission Name: </label>
                        <div class="position-relative has-icon-left">
                            <input type="text" id="name" name="name" required autocomplete="name" class="form-control"
                                   placeholder="Permission name Ex:user_edit">
                            <div class="form-control-position">
                                <i class="bx bx-coin-stack"></i>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Save')}}</button>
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
    <script src="{{asset('backend/js/scripts/pages/page-permissions.js')}}"></script>
    <script src="{{asset('backend/js/scripts/modal/components-modal.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/metisMenu.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/jquery.slimscroll.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/scripts.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>

    <script>
        $(document).ready(function() {
            $(document).on('click','.edit_btn',function(e){
                e.preventDefault();
                var form = $('#edit_modal_form');
                var el = $(this);
                form.find('#permission_id').val(el.data('id'));
                form.find('#name').val(el.data('name'));
            });
            $(document).on('click','.add_btn',function(e){
                e.preventDefault();
                var form = $('#edit_modal_form');
                form.find('#permission_id').val('');
                form.find('#name').val('');
            });

        } );
    </script>

@endsection
