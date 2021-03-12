@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Users Edit')
{{-- vendor styles --}}
@section('vendor-styles')
@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    <!-- users edit start -->
    <section class="users-edit">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-2" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center active" id="auth-tab" data-toggle="tab"
                               href="#auth" aria-controls="auth" role="tab" aria-selected="true">
                                <i class="bx bx-user mr-25"></i>
                                <span class="d-none d-sm-block">{{ __('Two Factor Authentication') }}</span>
                            </a>
                        </li>
                        @if (auth()->user()->two_factor_secret)
                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center" id="code-tab" data-toggle="tab"
                                   href="#code" aria-controls="code" role="tab" aria-selected="false">
                                    <i class="bx bx-info-circle mr-25"></i>
                                    <span class="d-none d-sm-block">{{ __('Two Factor Recovery Codes') }}</span>
                                </a>
                            </li>
                        @endif

                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active fade show" id="auth" aria-labelledby="auth-tab"
                             role="tabpanel">
                            <!-- users edit media object start -->
                            <form novalidate action="/user/two-factor-authentication" method="post" >
                            @csrf
                            <!-- users edit media object ends -->
                                <!-- users edit account form start -->
                                <div class="row">
                                    <div class="media-body text-center">
                                        @if (auth()->user()->two_factor_secret)
                                            @method('DElETE')
                                            <div class="text-center p-1">
                                                <h4> Two factor Authentication has been enabled.</h4>
                                            </div>

                                            {!! auth()->user()->twoFactorQrCodeSvg() !!}

                                            <div class="text-center pt-2">
                                                <button class="btn btn-danger">Disable</button>
                                            </div>
                                        @else
                                            <div class="text-center p-1">
                                                <h4> Two factor Authentication has been disabled.</h4>
                                                <div class="text-center pt-2">
                                                    <button class="btn btn-primary">Enable</button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </form>
                            <!-- users edit account form ends -->

                        </div>
                        <div class="tab-pane fade show" id="code" aria-labelledby="code-tab"
                             role="tabpanel">
                            <!-- users edit Info form start -->
                            <div class="row">

                                <div class="media-body text-center">

                                    @if (auth()->user()->two_factor_secret)
                                        <div class="text-center p-1">
                                            <h4> Two factor Recovery Code.</h4>
                                            <ul class="list-unstyled">
                                                @foreach (json_decode(decrypt(auth()->user()->two_factor_recovery_codes)) as $code)
                                                    <li>{{ $code }}</li>
                                                @endforeach
                                            </ul>
                                        </div>

                                    @endif
                                </div>
                            </div>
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

        });
        $('#lfm').filemanager('image');
    </script>
@endsection
