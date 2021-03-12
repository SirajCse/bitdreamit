@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','roles List')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/responsive.dataTables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/tables/datatable/rowReorder.dataTables.min.css')}}">
@endsection
{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
@endsection
@section('content')
    <!-- roles list start -->
    <section class="users-list-wrapper">
        <!-- create Role button-->
        <div class="invoice-create-btn mb-1">
            <a href="{{route('admin.role.add')}}" class="btn btn-primary glow invoice-create" role="button" aria-pressed="true">
                Create Role
            </a>
            {{--<button type="button" class="btn btn-primary glow" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target="#inlineRoleForm">
                Create Role
            </button>--}}
        </div>

        <div class="users-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- datatable start -->
                        <div class="table-responsive">
                            <table id="roles-list-datatable" class="table">
                                <thead>
                                <tr>
                                    <th>role name </th>
                                    <th>permissions</th>
                                    <th>last activity</th>
                                    <th>edit</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach($all_role as $data)
                                <tr>
                                    <td>{{$data->name}}</td>
                                    <td>@foreach($data->getPermissionNames() as $name)  <span class="badge badge-light-primary mb-sm-0">{{$name}}</span>  @endforeach</td>
                                    <td>{{$data->updated_at->diffForHumans()}}</td>
                                    <td>
                                        <a href="{{route('admin.user.role.edit',$data->id)}}"><i class="bx bx-edit-alt"></i></a>
                                        <a href="#"
                                           tabindex="0"
                                           data-id="{{$data->id}}"
                                           data-name="{{$data->name}}"
                                           data-content="
                                               <form method='post' action='{{route('admin.user.role.delete',$data->id)}}' id='delete_last'>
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
    <!-- roles list ends -->


    <!--Delete Role Modal -->
    <div class="modal fade text-left" id="delete_btn" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" >
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel4">Delete Role</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>
                        Are you sure ? To delete " <b id="role_name"></b> " Role.
                    </h5>
                </div>
                <div class="modal-footer center text-center" id="delete_container">
                </div>

            </div>
        </div>
    </div>
    <!--Permission form Modal -->
    <div class="modal fade text-left" id="inlineRoleForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Create Role</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form  action="{{route('admin.add.user.permission')}}" id="edit_modal_form" method="post">
                        @csrf
                        <input type="hidden" name="id" id="role_id">
                        <label>Role Name: </label>
                        <div class="position-relative has-icon-left">
                            <input type="text" id="name" name="name" required autocomplete="name" class="form-control"
                                   placeholder="Role name Ex:admin">
                            <div class="form-control-position">
                                <i class="bx bx-coin-stack"></i>
                            </div>
                        </div>

                        <label for="info-id-icon">Permission</label>
                        <div class="form-group row">
                            <ul class="list-unstyled mb-0">
                                {{--@foreach ($all_permission as $data)--}}
                                    <li class="d-inline-block mr-2 mb-1">
                                        <fieldset>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox"   name="permissions[{{--{{$data->name}}--}}]" >
                                                <label>{{--{{$data->name}}--}} user_aarr</label>
                                            </div>
                                        </fieldset>
                                    </li>
                               {{-- @endforeach--}}

                            </ul>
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
    <script src="{{asset('backend/js/scripts/pages/page-roles.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            $(document).on('click', '.delete_btn', function (e) {
                e.preventDefault();
                var el = $(this);
                $('#role_name' ).replaceWith( '<b id="role_name">'+el.data('name')+'</b>' );
                $("#delete_last").remove();
                $("#delete_container").append(el.data('content'));

            });
        });
    </script>
@endsection
