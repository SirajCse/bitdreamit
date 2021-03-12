@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Users List')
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
@endsection
@section('content')
    <!-- users list start -->
    <section class="users-list-wrapper">
        <!-- create invoice button-->
        <div class="invoice-create-btn mb-1">
            <a href="{{route('admin.new.user')}}" class="btn btn-primary glow invoice-create" role="button" aria-pressed="true">
                Create User
            </a>
        </div>
        <div class="users-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- datatable start -->
                        <div class="table-responsive">
                            <table id="users-list-datatable" class="table table-striped dataex-html5-selectors">
                                <thead>
                                <tr>
                                    {{--<th>id</th>--}}
                                    <th>username</th>
                                    <th>name</th>
                                    <th>verified</th>
                                    <th>role</th>
                                    <th>status</th>
                                    <th>last activity</th>
                                    <th>edit</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_user as $data)
                                <tr>
                                    {{--<td>{{$data->id}}</td>--}}
                                    {{--<td><a href="{{asset('page-users-view')}}">{{$data->username}}</a></td>--}}
                                    <td>{{$data->username}}</td>
                                    <td>{{$data->name}}</td>
                                    <td><span class="badge badge-light-primary mb-sm-0 mb-25 mr-50">@if($data->email_verified) {{"yes"}} @else {{"no"}} @endif </span></td>
                                    <td>@foreach($data->getRoleNames() as $name)  <span class="badge badge-light-primary mb-sm-0 mb-25 mr-50">{{$name}}</span>  @endforeach</td>
                                    <td><span class="badge badge-light-success">@if($data->status==1) {{"Active"}} @elseif($data->status==2) {{"Deactive"}} @elseif($data->status==3) {{"Bannd"}} @else {{"Undifined"}} @endif</span></td>
                                    <td>{{$data->updated_at->diffForHumans()}}</td>
                                    <td>
                                        <a  href="{{route('admin.edit.user',$data->id)}}"><i class="bx bx-edit-alt"></i></a>
                                        <a href="#"
                                           tabindex="0"
                                           data-id="{{$data->id}}"
                                           data-username="{{$data->username}}"
                                           data-content="
                                               <form method='post' action='{{route('admin.delete.user',$data->id)}}' id='delete_last'>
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
    <!--Delete User Modal -->
    <div class="modal fade text-left" id="delete_btn" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" >
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel4">Delete User</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>
                        Are you sure ? To delete " <b id="user_name"></b> " User.
                    </h5>
                </div>
                <div class="modal-footer center text-center" id="delete_container">
                </div>

            </div>
        </div>
    </div>
@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.html5.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/jszip.min.js')}}"></script>//Excel
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.colVis.min.js')}}"></script>//Visibility
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.print.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/pdfmake.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/vfs_fonts.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/pages/page-users.js')}}"></script>
    <script>
        $(document).ready(function () {
            $(document).on('click', '.delete_btn', function (e) {
                e.preventDefault();
                var el = $(this);
                $('#user_name' ).replaceWith( '<b id="user_name">'+el.data('username')+'</b>' );
                $("#delete_last").remove();
                $("#delete_container").append(el.data('content'));

            });
        });
    </script>
@endsection
