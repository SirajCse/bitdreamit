@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Profile Edit')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/forms/validation/form-validation.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/pickers/pickadate/pickadate.css')}}">
@endsection

{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
@endsection

@section('content')
    <!-- users edit start -->
    <section class="users-edit">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-2" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center active" id="account-tab" data-toggle="tab"
                               href="#account" aria-controls="account" role="tab" aria-selected="true">
                                <i class="bx bx-user mr-25"></i><span class="d-none d-sm-block">Profile</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" id="password-tab" data-toggle="tab"
                               href="#password" aria-controls="password" role="tab" aria-selected="true">
                                <i class="bx bx-user mr-25"></i>
                                <span class="d-none d-sm-block">Password Change</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" id="information-tab" data-toggle="tab"
                               href="#information" aria-controls="information" role="tab" aria-selected="false">
                                <i class="bx bx-info-circle mr-25"></i><span class="d-none d-sm-block">Information</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active fade show" id="account" aria-labelledby="account-tab" role="tabpanel">
                            <!-- users edit media object start -->
                            <form novalidate action="{{route('admin.update.user')}}" method="post" enctype="multipart/form-data">
                                @csrf
                            <div class="media mb-2">
                                <div id="holder" class="mr-2">
                                    <img  src="{{$user_details->thumb()}}" alt="users avatar" class="users-avatar-shadow rounded-circle" height="64" width="64">
                                </div>
                                <div class="media-body">
                                    <h4 class="media-heading">{{$user_details->name}}</h4>
                                    <div class="col-12 px-0 d-flex">
                                        <a href="#" id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-sm btn-primary mr-25">Change</a>
                                       {{-- <a href="#" class="btn btn-sm btn-light-secondary">Reset</a>--}}
                                    </div>
                                    <input id="thumbnail"  hidden type="text" name="profile_image" value="{{$user_details->profile_image}}">
                                </div>
                            </div>
                                <input type="hidden" name="id" value="{{$user_details->id}}">
                                <div class="row">
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Username</label>
                                                <input type="text" class="form-control" name="username" placeholder="Username"
                                                       value="{{$user_details->username}}" required data-validation-required-message="This username field is required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Name</label>
                                                <input type="text" class="form-control" name="name" placeholder="Name"
                                                       value="{{$user_details->name}}" required
                                                       data-validation-required-message="This name field is required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>E-mail</label>
                                                <input type="email" class="form-control" name="email" placeholder="Email"
                                                       value="{{$user_details->email}}" required
                                                       data-validation-required-message="This email field is required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>Role</label>
                                            <select class="select2 form-control disabled" disabled multiple="multiple" >
                                                @foreach($user_details->getRoleNames() as $role)
                                                    <option selected>{{$role}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                       {{-- '1 => active,0=>undefined,2=>deactive,3=>band'--}}
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control select2" disabled name="status">
                                                <option selected>@if ($user_details->status=0) Undefined @elseif($user_details->status=1) Active @elseif($user_details->status=2) Deactive @else Banned @endif</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Mobile</label>
                                            <input type="number" class="form-control" name="phone" required placeholder="Phone number"
                                                  value="{{$user_details->phone}}" data-validation-required-message="This phone number field is required">
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
                                        <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1">Save
                                            changes</button>
                                        {{--<button type="reset" class="btn btn-light">Cancel</button>--}}
                                    </div>
                                </div>
                            </form>
                            <!-- users edit account form ends -->
                        </div>

                        <div class="tab-pane fade show" id="password" aria-labelledby="password-tab" role="tabpanel">
                            <!-- users edit media object start -->
                            <form novalidate action="{{route('admin.user.password.change')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{$user_details->id}}">
                                <div class="row">
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Previous Password</label>
                                                <input type="text" class="form-control" name="previous" required  data-validation-required-message="This previous field is required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Change Password</label>
                                                <input type="text" class="form-control" name="password" required data-validation-required-message="This password field is required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Confirm Password</label>
                                                <input type="text" class="form-control" name="password_confirmation" required
                                                       data-validation-required-message="This confirm password field is required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
                                        <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1">Save</button>
                                    </div>
                                </div>
                            </form>
                            <!-- users edit account form ends -->

                        </div>
                        <div class="tab-pane fade show" id="information" aria-labelledby="information-tab" role="tabpanel">
                            <!-- users edit Info form start -->
                            <form novalidate>
                                <div class="row">
                                    <div class="col-12 col-sm-6">
                                        <h5 class="mb-1"><i class="bx bx-link mr-25"></i>Social Links</h5>
                                        <div class="form-group">
                                            <label>Twitter</label>
                                            <input class="form-control" type="text" value="https://www.twitter.com/">
                                        </div>
                                        <div class="form-group">
                                            <label>Facebook</label>
                                            <input class="form-control" type="text" value="https://www.facebook.com/">
                                        </div>
                                        <div class="form-group">
                                            <label>Google+</label>
                                            <input class="form-control" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label>LinkedIn</label>
                                            <input class="form-control" type="text">
                                        </div>
                                        <div class="form-group">
                                            <label>Instagram</label>
                                            <input class="form-control" type="text" value="https://www.instagram.com/">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 mt-1 mt-sm-0">
                                        <h5 class="mb-1"><i class="bx bx-user mr-25"></i>Personal Info</h5>
                                        <div class="form-group">
                                            <div class="controls position-relative">
                                                <label>Birth date</label>
                                                <input type="text" class="form-control birthdate-picker"
                                                       placeholder="Birth date"
                                                       data-validation-required-message="This birthdate field is required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Country</label>
                                            <select class="form-control" id="accountSelect">
                                                <option>USA</option>
                                                <option>India</option>
                                                <option>Canada</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Languages</label>
                                            <select class="form-control" id="users-language-select2" multiple="multiple">
                                                <option value="English" selected>English</option>
                                                <option value="Spanish">Spanish</option>
                                                <option value="French">French</option>
                                                <option value="Russian">Russian</option>
                                                <option value="German">German</option>
                                                <option value="Arabic" selected>Arabic</option>
                                                <option value="Sanskrit">Sanskrit</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Phone</label>
                                                <input type="text" class="form-control" placeholder="Phone number"
                                                       value="(+656) 254 2568"
                                                       data-validation-required-message="This phone number field is required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="controls">
                                                <label>Address</label>
                                                <input type="text" class="form-control" placeholder="Address"
                                                       data-validation-required-message="This Address field is required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>Website</label>
                                            <input type="text" class="form-control" placeholder="Website address">
                                        </div>
                                        <div class="form-group">
                                            <label>Favourite Music</label>
                                            <select class="form-control" id="users-music-select2" multiple="multiple">
                                                <option value="Rock">Rock</option>
                                                <option value="Jazz" selected>Jazz</option>
                                                <option value="Disco">Disco</option>
                                                <option value="Pop">Pop</option>
                                                <option value="Techno">Techno</option>
                                                <option value="Folk" selected>Folk</option>
                                                <option value="Hip hop">Hip hop</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>Favourite movies</label>
                                            <select class="form-control" id="users-movies-select2" multiple="multiple">
                                                <option value="The Dark Knight" selected>The Dark Knight
                                                </option>
                                                <option value="Harry Potter" selected>Harry Potter</option>
                                                <option value="Airplane!">Airplane!</option>
                                                <option value="Perl Harbour">Perl Harbour</option>
                                                <option value="Spider Man">Spider Man</option>
                                                <option value="Iron Man" selected>Iron Man</option>
                                                <option value="Avatar">Avatar</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
                                        <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1">Save
                                            changes</button>
                                        <button type="reset" class="btn btn-light">Cancel</button>
                                    </div>
                                </div>
                            </form>
                            <!-- users edit Info form ends -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- users edit ends -->
@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')
    <script src="{{asset('backend/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('backend/vendors/js/forms/validation/jqBootstrapValidation.js')}}"></script>
    <script src="{{asset('backend/vendors/js/pickers/pickadate/picker.js')}}"></script>
    <script src="{{asset('backend/vendors/js/pickers/pickadate/picker.date.js')}}"></script>
@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/forms/select/form-select2.js')}}"></script>
    <script src="{{asset('backend/js/scripts/navs/navs.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    <script>
        $(document).ready(function () {
            $('#holder>img').attr('height',64);
        });

        $('#lfm').filemanager('image');
    </script>
@endsection
