@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Blog Category List')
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
@endsection
@section('content')
    <!-- users list start -->
    <section class="users-list-wrapper">
        <!-- create Role button-->
        <div class="invoice-create-btn mb-1">
            <a href="{{route('admin.blog.create')}}" class="btn btn-primary glow invoice-create" role="button" aria-pressed="true">
                Create Blog
            </a>
        </div>

        <div class="services-list-table">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <!-- datatable start -->
                        <div class="table-responsive row">
                            <table id="services-list-datatable" class="table">
                                <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Feature</th>
                                    <th>Category</th>
                                    <th>FAQs</th>
                                    <th>Excerpt</th>
                                    <th>Description</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody class="pr-2">
                                @foreach($all_blogs as $data)
                                    <tr>
                                        <td>{{$data->title}}</td>
                                        <td><img src="{{$data->thumb()}}" class="mr-50" alt="Service" height="100"></td>
                                        <td>{{$data->status}}</td>
                                        <td>{{$data->feature}}</td>
                                        <td>{{$data->category->name}}</td>
                                        <td>{{$data->category->name}}</td>
                                        <td>{!! $data->excerpt !!}</td>
                                        <td>{!! $data->description !!}</td>
                                        <td width="15%">{{$data->updated_at->diffForHumans()}}</td>
                                        <td width="2%" >
                                            <a href="{{route('admin.blog.edit',$data->id)}}"><i class="bx bx-edit-alt"></i></a>

                                            <a href="#"
                                               tabindex="0"
                                               data-id="{{$data->id}}"
                                               data-title="{{$data->title}}"
                                               data-content="
                                               <form method='post' action='{{route('admin.blog.destroy',$data)}}' id='delete_last'>
                                               <input type='hidden' name='id' value='{{$data->id}}'>
                                               <input type='hidden' name='_token' value='{{csrf_token()}}'>
                                               <input type='hidden' name='_method' value='delete' />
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
    <div class="modal fade text-left" id="delete_btn" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" >
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel4">Delete Blog Post</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>
                        Are you sure ? To delete " <b id="category_name"></b> " Blog.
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
@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/pages/page-service.js')}}"></script>
    <script src="{{asset('backend/js/scripts/modal/components-modal.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.html5.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/jszip.min.js')}}"></script>//Excel
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.colVis.min.js')}}"></script>//Visibility
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.print.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/buttons.bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/pdfmake.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/vfs_fonts.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>

    <script>
        $(document).ready(function () {
            $(document).on('click', '.delete_btn', function (e) {
                e.preventDefault();
                var el = $(this);
                $('#category_name' ).replaceWith( '<b id="category_name">'+el.data('title')+'</b>' );
                /*if ($('#category_name').length == 1)
                    $('#category_name').replace('<b id="category_name">'+el.data('name')+'</b>');
                else
                    $('#category_name').append('<b id="category_name">'+el.data('name')+'</b>');*/
                $("#delete_last").remove();
                $("#delete_container").append(el.data('content'));

            });
        });

        $('#lfm').filemanager('image');
        $('#edit_lfm').filemanager('image');
    </script>

@endsection
