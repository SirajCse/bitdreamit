@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Price Plan Category List')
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
                Create Price Plan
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
                                    <th>Status</th>
                                    <th>Feature</th>
                                    <th>Title</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($all_price_plan as $data)
                                    <tr>
                                        <td>{{$data->service_title}}</td>
                                        <td>{{$data->status}}</td>
                                        <td>{{$data->feature}}</td>
                                        <td>{{$data->title}}</td>
                                        <td width="15%">{{$data->updated_at->diffForHumans()}}</td>
                                        <td width="2%" >

                                            <a href="{{route('admin.price.edit',$data->id)}}">
                                                <i class="bx bx-edit-alt"></i>
                                            </a>


                                            <a href="#"
                                               tabindex="0"
                                               data-id="{{$data->id}}"
                                               data-title="{{$data->service_title}}"
                                               data-content="
                                               <form method='post' action='{{route('admin.price.destroy',$data->id)}}' id='delete_last'>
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
        <div class="modal-dialog  modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel4">Delete Price Plan Category </h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>
                        Are you sure ? To delete " <b id="category_name"></b> " Price Plane.
                    </h5>
                </div>
                <div class="modal-footer center text-center" id="delete_container">
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-full" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Create Price Plan</h4>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{route('admin.price.store')}}" id="add_modal_form" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <label>Name<sup class="text-danger">*</sup></label>
                            <div class="col-sm-6 position-relative ">
                                <input type="text" id="title" name="service_title" required autocomplete="service_title" class="form-control"
                                       placeholder="Ex:Lab Services">
                            </div>
                            <div class="col-sm-3 custom-control custom-switch mr-2 mb-1">
                                <p class="mb-0">{{__('Status Publish/Unpublished')}}</p>
                                <input type="checkbox" class="custom-control-input" name="status" id="status">
                                <label class="custom-control-label " for="status">
                                    <span class="switch-icon-left "><i class="bx bx-door-open"></i></span>
                                    <span class="switch-icon-right"><i class="bx bx-lock-alt"></i></span>
                                </label>
                            </div>

                            <div class="col-sm-2 custom-control custom-switch mr-2 mb-1">
                                <p class="mb-0">{{__('Feature On/Off')}}</p>
                                <input type="checkbox" class="custom-control-input" name="feature" id="feature">
                                <label class="custom-control-label" for="feature">
                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                </label>
                            </div>

                            <div class="col-12 pt-1">
                                <div class="row col-sm-12">
                                    <div class="col-sm-4">
                                        <label>Basic Title<sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control form-control-sm" name="basic_title" value="Basic"  placeholder="Title" required
                                               data-validation-required-message="This name field is required">
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Premium Title<sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control form-control-sm" name="premium_title" value="Premium" placeholder="Title" required
                                               data-validation-required-message="This name field is required">
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Business Title<sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control form-control-sm" name="business_title" value="Business"  placeholder="Title" required
                                               data-validation-required-message="This name field is required">
                                    </div>
                                </div>
                                <div class="row col-sm-12">
                                    <div class="col-sm-4">
                                        <label>Basic Note<sup class="text-danger">*</sup></label>
                                        <fieldset class="form-label-group">
                                            <textarea class="form-control " required  rows="2" name="basic_note" title="Basic Note" placeholder="Please enter Note"></textarea>
                                        </fieldset>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Premium Note<sup class="text-danger">*</sup></label>
                                        <fieldset class="form-label-group">
                                            <textarea class="form-control " required rows="2" name="premium_note" title="Premium Note" placeholder="Please enter Note"></textarea>
                                        </fieldset>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Business Note<sup class="text-danger">*</sup></label>
                                        <fieldset class="form-label-group">
                                            <textarea class="form-control " rows="2" required name="business_note" title="Business Note" placeholder="Please enter Note"></textarea>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="row col-sm-12">
                                    <label for="price">Price <sup class="text-danger">*</sup></label>
                                    <div class="row col-sm-4">
                                        <div class="col-sm-6">
                                            <label>Basic Monthly</label>
                                            <input type="number" class="form-control form-control-sm" name="basic_monthly"   placeholder="Price" required
                                                   data-validation-required-message="This name field is required">
                                        </div>

                                        <div class="col-sm-6">
                                            <label>Basic Yearly</label>
                                            <input type="number" class="form-control form-control-sm" name="basic_yearly"   placeholder="Title" required
                                                   data-validation-required-message="This name field is required">
                                        </div>
                                    </div>
                                    <div class="row col-sm-4">
                                        <div class="col-sm-6">
                                            <label>Prem Monthly</label>
                                            <input type="number" class="form-control form-control-sm" name="premium_monthly"   placeholder="Title" required
                                                   data-validation-required-message="This name field is required">
                                        </div>

                                        <div class="col-sm-6">
                                            <label>Prem Yearly</label>
                                            <input type="number" class="form-control form-control-sm" name="premium_yearly"  placeholder="Title" required
                                                   data-validation-required-message="This name field is required">
                                        </div>
                                    </div>
                                    <div class="row col-sm-4">
                                        <div class="col-sm-6">
                                            <label>Busin Monthly</label>
                                            <input type="number" class="form-control form-control-sm" name="business_monthly"  placeholder="Price" required
                                                   data-validation-required-message="This name field is required">
                                        </div>

                                        <div class="col-sm-6">
                                            <label>Busin Yearly</label>
                                            <input type="number" class="form-control form-control-sm" name="business_yearly" placeholder="Price" required
                                                   data-validation-required-message="This name field is required">
                                        </div>
                                    </div>
                                </div>

                                <div class="form repeater-default">
                                    <div data-repeater-list="information">
                                        <label class="p-1">Compare Information</label>
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4 form-group">
                                                <label>Basic</label>
                                            </div>
                                            <div class="col-md-4 col-sm-4 form-group">
                                                <label>Permium</label>
                                            </div>
                                            <div class="col-md-4 col-sm-4 form-group">
                                                <label>Business</label>
                                            </div>
                                        </div>
                                        <div data-repeater-item>
                                            <div class="row justify-content-between">
                                                <div class="col-md-3 col-sm-3 form-group">
                                                    <input type="text" class="form-control form-control-sm" title="Basic Info"  placeholder="Basic Info" name="basic_info" >
                                                </div>
                                                <div class="col-md-4 col-sm-4 form-group">
                                                    <input type="text" class="form-control form-control-sm" title="Premium Info"  placeholder="Premium Info" name="premium_info" >
                                                </div>
                                                <div class="col-md-4 col-sm-4 form-group">
                                                    <input type="text" class="form-control form-control-sm" title="Business Info"  placeholder="Business Info" name="business_info" >
                                                </div>

                                                <div class="col-md-1 col-sm-12  form-group d-flex">
                                                    <button class="btn btn-danger btn-sm text-nowrap" data-repeater-delete type="button">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="form-group pt-1">
                                        <div class="col">
                                            <button class="btn btn-primary btn-sm" data-repeater-create type="button">
                                                Add </button>
                                        </div>
                                    </div>
                                </div>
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
    <script src="{{asset('backend/js/scripts/pages/page-service-category.js')}}"></script>
    <script src="{{asset('backend/js/scripts/modal/components-modal.js')}}"></script>
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script src="{{asset('backend/vendors/js/tables/datatable/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    {{--<script src="{{asset('backend/vendors/js/tables/datatable/dataTables.select.min.js')}}"></script>--}}

    <script>
        $(document).ready(function () {
            $(document).on('click', '.delete_btn', function (e) {
                e.preventDefault();
                console.log('ssss')
                var el = $(this);
                $('#category_name' ).replaceWith( '<b id="category_name">'+el.data('title')+'</b>' );
                $("#delete_last").remove();
                $("#delete_container").append(el.data('content'));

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

        $('#lfm').filemanager('image');
        $('#edit_lfm').filemanager('image');
    </script>

@endsection
