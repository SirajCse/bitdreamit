@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Form Layout')
@section('content')

    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Create Role with permission</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" action="{{route('admin.user.role.add')}}" method="post">
                                @csrf
                                {{--<input type="hidden" name="id" id="role_id">--}}
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="first-name-icon">Role Name</label>
                                                <div class="position-relative has-icon-left col-sm-12">
                                                    <input type="text" id="role-name-icon" class="form-control" name="name"
                                                           placeholder="Role Name">
                                                    <div class="form-control-position">
                                                        <i class="bx bx-user"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="info-id-icon">Permission</label>
                                                <div class="form-group row">
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach ($all_permission as $data)
                                                            <li class="d-inline-block mr-2 mb-1">
                                                                <fieldset>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input type="checkbox"   name="permissions[{{$data->name}}]" >
                                                                        <label>{{$data->name}}</label>
                                                                    </div>
                                                                </fieldset>
                                                            </li>
                                                        @endforeach

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
                                            <button type="reset" class="btn btn-light-secondary mr-1 mb-1">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Vertical form layout section end -->

@endsection
