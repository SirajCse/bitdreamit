@extends('layouts.fullLayoutMaster')
{{-- page title --}}
@section('title','Forgot Password')
{{-- page scripts --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/authentication.css')}}">
@endsection

@section('content')
    <!-- forgot password start -->
    <section class="row flexbox-container">
        <div class="col-xl-7 col-md-9 col-10  px-0">
            <div class="card bg-authentication mb-0">
                <div class="row m-0">
                    <!-- left section-forgot password -->
                    <div class="col-md-6 col-12 px-0">
                        <div class="card disable-rounded-right mb-0 p-2">
                            <div class="card-header pb-1">
                                <div class="card-title">
                                    <h4 class="text-center mb-2">{{ __('Two factor Challenge') }}</h4>
                                </div>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    <div class="text-muted text-center mb-2">
                                        <small>{{ __('Please enter your authentication code to login.') }}</small></div>
                                    <form class="mb-2" method="POST" action="{{ route('two-factor.login') }}">
                                        @csrf
                                        <div class="form-group mb-2">
                                            <label class="text-bold-600"
                                                   for="exampleInputEmailPhone1">{{ __('Authentication code:') }}</label>

                                            <input id="code" type="code"
                                                   class="form-control @error('code') is-invalid @enderror"
                                                   name="code" required autocomplete="current-code">

                                            @error('code')
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror

                                        </div>
                                        <button type="submit" class="btn btn-primary glow position-relative w-100">{{ __('Submit') }}
                                            <i id="icon-arrow" class="bx bx-right-arrow-alt"></i>
                                        </button>
                                    </form>

                                    <div class="divider mb-2">
                                        <div class="divider-text"> {{ __('Or Two factor Recovery Code') }}</div>
                                    </div>
                                    <form class="mb-2" method="POST" action="{{ route('two-factor.login') }}">
                                        @csrf
                                        <div class="form-group mb-2">
                                            <label class="text-bold-600"
                                                   for="exampleInputEmailPhone1">{{ __('Recovery Code:') }}</label>
                                            <input id="recovery_code" type="recovery_code" class="form-control"
                                                   name="recovery_code" required autocomplete="current-recovery_code">
                                        </div>
                                        <button type="submit" class="btn btn-primary glow position-relative w-100">{{ __('Submit') }}
                                            <i id="icon-arrow" class="bx bx-right-arrow-alt"></i>
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- right section image -->
                    <div class="col-md-6 d-md-block d-none text-center align-self-center">
                        <img class="img-fluid" src="{{asset('backend/images/pages/forgot-password.png')}}"
                             alt="branding logo" width="300">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- forgot password ends -->
@endsection
