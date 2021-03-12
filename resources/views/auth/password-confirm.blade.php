@extends('layouts.fullLayoutMaster')
{{-- page title --}}
@section('title','Reset Password')
{{-- page scripts --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/authentication.css')}}">
@endsection
@section('content')
    <!-- lock screen starts -->
    <section class="row flexbox-container">
        <div class="col-xl-7 col-10">
            <div class="card bg-authentication mb-0">
                <div class="row m-0">
                    <!-- left lock screen section -->
                    <div class="col-md-6 col-12 px-0">
                        <div class="card disable-rounded-right mb-0 p-2">
                            <div class="card-header pb-1">
                                <div class="card-title">
                                    <h4 class="text-center mb-1">{{ __('Confirm password before continuing.') }}</h4>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form method="POST" action="{{ route('password.confirm') }}">
                                        @csrf
                                        <input type="hidden" name="token" value="{{ request()->token }}">
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputPassword1">Password</label>
                                            <input type="password" class="form-control" id="exampleInputPassword1"
                                                   name="password" required autocomplete="current-password"
                                                   placeholder="Password">
                                        </div>
                                        <div class="text-center mb-1">
                                            <a href="{{ route('password.request') }}" class="card-link">{{ __('Forgot Your Password?') }}{{--<small>Are you not John Doe ?</small>--}}</a>
                                        </div>
                                        <button type="submit"
                                                class="btn btn-primary glow position-relative w-100">{{ __('Confirm Password') }}
                                            <i id="icon-arrow" class="bx bx-right-arrow-alt"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- right image section -->
                    <div class="col-md-6 d-md-block d-none text-center align-self-center">
                        <img class="img-fluid" src="{{asset('backend/images/pages/lock-screen.png')}}"
                             alt="branding logo"
                             width="350">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- lock screen ends -->
@endsection
