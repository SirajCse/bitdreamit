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
                                    <h4 class="text-center mb-2">{{ __('Verify Your Email Address') }}</h4>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="text-center mb-1">
                                        <small>{{ __('Before proceeding, please check your email for a verification link.') }}
                                            {{ __('If you did not receive the email') }}</small>
                                    </div>
                                    <form method="POST" action="{{ route('verification.send') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary glow position-relative w-100">{{ __('click here to request another') }}<i id="icon-arrow" class="bx bx-right-arrow-alt"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- right image section -->
                    <div class="col-md-6 d-md-block d-none text-center align-self-center">
                        <img class="img-fluid" src="{{asset('backend/images/pages/lock-screen.png')}}" alt="branding logo"
                             width="350">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- lock screen ends -->
@endsection
