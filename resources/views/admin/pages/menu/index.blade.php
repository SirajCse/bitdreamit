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
    <section class="menus-list-wrapper">
        <!-- create Role button-->
        <div class="invoice-create-btn mb-1">
            <button type="button" class="btn btn-primary glow add_btn" data-backdrop="static" data-keyboard="false" data-toggle="modal" data-target="#inlineMenuForm">
                Create Menu
            </button>
        </div>

        <div class="menus-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- datatable start -->
                        <div class="table-responsive">
                            <table id="menus-list-datatable" class="table">
                                <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>last activity</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_menu as $data)
                                    <tr>
                                        <td>{{$data->title}}</td>

                                        <td>
                                            @if($data->status == 'default')
                                                <span class="badge badge-light-success">{{__('Default Menu')}}</span>
                                            @else
                                                <form action="{{route('menu.default',$data->id)}}" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-info btn-sm  set_default_menu">{{__('Set Default')}}</button>
                                                </form>
                                            @endif
                                        </td>
                                        <td>{{$data->updated_at->diffForHumans()}}</td>
                                        <td>
                                            <a href="{{route('menu.edit',$data->id)}}"><i class="bx bx-edit-alt"></i></a>

                                            <a tabindex="0"  role="button"
                                               data-toggle="popover" data-trigger="focus" data-html="true" title="Are you sure to delete this permission?"
                                               data-content="
                                               <form method='POST' action='{{route('menu.destroy',$data->id)}}'>
                                               <input type='hidden' name='_token' value='{{ csrf_token() }}'/>
                                               <input type='hidden' name='_method' value='DELETE'>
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
    <div class="modal fade text-left" id="inlineMenuForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Create Menu</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form  action="{{route('menu.store')}}" id="edit_modal_form" method="post">
                        @csrf
                        @method('POST')
                        <label>Menu Title: </label>
                        <div class="position-relative has-icon-left">
                            <input type="text" id="title" name="title" required autocomplete="title" class="form-control"
                                   placeholder="Ex:primary menu">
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
    <script src="{{asset('backend/js/scripts/pages/page-menus.js')}}"></script>
    <script src="{{asset('backend/js/scripts/modal/components-modal.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/metisMenu.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/jquery.slimscroll.min.js')}}"></script>
    <script src="{{asset('backend/js/scripts/nexe/scripts.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>

@endsection
