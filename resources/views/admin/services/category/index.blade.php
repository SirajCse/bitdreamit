@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Service Category List')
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
            <button type="button" class="btn btn-primary glow add_btn" data-backdrop="static" data-keyboard="false"
                    data-toggle="modal" data-target="#inlineForm">
                Create Category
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
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Feature</th>
                                    <th>Description</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_category as $data)
                                    <tr>
                                        <td>{{$data->name}}</a></td>
                                        <td><img src="{{$data->thumb()}}" class="mr-50" alt="card" height="40" width="40"></td>
                                        <td>{{$data->status}}</a></td>
                                        <td>{{$data->feature}}</a></td>
                                        <td>{{$data->description}}</a></td>
                                        <td width="15%">{{$data->updated_at->diffForHumans()}}</td>
                                        <td width="2%" >

                                            <a href="#"
                                               data-id="{{$data->id}}"
                                               data-name="{{$data->name}}"
                                               data-status="{{$data->status}}"
                                               data-feature="{{$data->feature}}"
                                               data-image_url="{{$data->thumb()}}"
                                               data-image="{{$data->image}}"
                                               data-description="{{$data->description}}"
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
                                               <form method='post' action='{{route('admin.service.category.destroy',$data->id)}}' id='delete_last'>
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
    <div class="modal fade text-left" id="delete_btn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel4"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel4">Delete Category Service</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>
                        Are you sure ? To delete " <b id="category_name"></b> " Service Category.
                    </h5>
                </div>
                <div class="modal-footer center text-center" id="delete_container">
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Create Service Category</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.service.category.store')}}" id="add_modal_form" method="post" enctype="multipart/form-data">
                        @csrf
                        <label>Service Category Name: </label>
                        <div class="position-relative ">
                            <input type="text" id="name" name="name" required autocomplete="name" class="form-control"
                                   placeholder="Ex:Lab Services">
                        </div>
                        <label>Image: </label>

                        <div class="position-relative">
                            <div id="holder" class="text-center p-1"></div>
                            <div class="text-center">
                                       <span class="input-group-btn">
                                         <a id="lfm" data-input="thumbnail" data-preview="holder"
                                            class="btn btn-primary">
                                           <i class="fa fa-picture-o"></i> Choose
                                         </a>
                                       </span>
                                <input id="thumbnail" hidden  type="text" name="image">
                            </div>

                        </div>

                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">{{__('Status Publish/Unpublished')}}</p>
                            <input type="checkbox" class="custom-control-input" name="status" id="status">
                            <label class="custom-control-label " for="status">
                                <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                            </label>
                        </div>

                        <div class="custom-control custom-switch mr-2 mb-1">
                            <p class="mb-0">{{__('Feature On/Off')}}</p>
                            <input type="checkbox" class="custom-control-input" name="feature" id="feature">
                            <label class="custom-control-label" for="feature">
                                <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                            </label>
                        </div>

                        <div class="position-relative ">
                            <label for="textarea-counter">Description</label>
                            <fieldset class="form-label-group mb-0">
                                <textarea class="form-control " id="contact_page_meta_tags" rows="2" name="description"
                                          placeholder="Please description"></textarea>
                            </fieldset>
                        </div>
                        <label>Service Category Order: </label>
                        <div class="position-relative ">
                            <input type="number" id="order" name="order" autocomplete="name" class="form-control"
                                   value="0">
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
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Service Category</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    {{--{!! Form::open(['route' => ['admin.service.category.update','test'],'id'=>'edit_modal_form','method'=>'POST']) !!}--}}
                    <form  action="{{route('admin.service.category.update','id')}}" id="edit_modal_form" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit_category_id">
                    {{--<label>Service Category Name: </label>
                    <div class="position-relative ">
                        <input type="text" id="edit_name" name="name" required autocomplete="name" class="form-control"
                               placeholder="Ex:Lab Services">
                    </div>--}}

                        <div class="row p-1">
                            <div class="col-12">
                                <fieldset>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Name</span>
                                        </div>
                                        <input type="text" id="edit_name" name="name" required autocomplete="name" aria-label="Name" class="form-control" placeholder="Name">
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                        <div class="form-inline ">
                            <label class="pl-2">Image:  </label>
                            <div class="position-relative text-center form-inline pr-2 pl-2">
                                <div id="holder2" class="text-center form-inline pr-2">
                                    <img id="image_url" class="mr-50" alt="card" height="120px">
                                </div>
                                <div class="text-center form-inline">
                                <span class="input-group-btn">
                                     <a id="edit_lfm" data-input="thumbnail2" data-preview="holder2" class="btn btn-light-primary">
                                       <i class="fa fa-picture-o"></i> Choose
                                     </a>
                                </span>
                                    <input id="thumbnail2" hidden class="form-control" type="text" name="image">
                                </div>
                            </div>
                        </div>

                        <div class="custom-control custom-switch custom-control-inline mb-1 pt-2">
                            <span>{{__('Status Publish/Unpublished')}}</span>&nbsp;
                            <input type="checkbox" class="custom-control-input pr-2" name="status" id="edit_status">
                            <label class="custom-control-label mr-1" for="edit_status">
                                <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                            </label>
                        </div>

                        <div class="custom-control custom-switch custom-control-inline mb-1 pt-2 ">
                            <span>{{__('Feature On/Off')}}</span>&nbsp;
                            <input type="checkbox" class="custom-control-input pr-2" name="feature" id="edit_feature">
                            <label class="custom-control-label mr-1" for="edit_feature">
                                <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                                <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                            </label>
                        </div>


                    <div class="position-relative ">
                        <label for="textarea-counter">Description</label>
                        <fieldset class="form-label-group mb-0">
                            <textarea class="form-control " id="edit_description" rows="2" name="description"
                                      placeholder="Please description"></textarea>
                        </fieldset>
                    </div>
                        <div class="row pt-1">
                            <div class="col-12">
                                <fieldset>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Order</span>
                                        </div>
                                        <input type="text" id="edit_order" name="order" required autocomplete="order" aria-label="order" class="form-control" placeholder="0">
                                    </div>
                                </fieldset>
                            </div>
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
                form.find('#edit_category_id').val(el.data('id'));
                form.find('#edit_name').val(el.data('name'));
                form.find('#thumbnail2').val(el.data('image'));
                form.find('#image_url').attr('src', el.data('image_url'));
                if (el.data('status') == 'on')
                    form.find('#edit_status').attr('checked', 'checked');

                if (el.data('feature') == 'on')
                    form.find('#edit_feature').attr('checked', 'checked');
                form.find('#edit_order').val(el.data('order'));
                form.find('#edit_description').val(el.data('description'));
            });
            /*$(document).on('click', '.add_btn', function (e) {
                e.preventDefault();
                var form = $('#edit_modal_form');
            });*/
            $(document).on('click', '.delete_btn', function (e) {
                e.preventDefault();
                var el = $(this);
                $('#category_name' ).replaceWith( '<b id="category_name">'+el.data('name')+'</b>' );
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
