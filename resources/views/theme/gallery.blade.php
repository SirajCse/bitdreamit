@extends('theme.layouts.layoutMaster')
{{-- page title --}}
@section('title','Home')

{{-- vendor styles --}}
@section('vendor-styles')


@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    <div class="no-bottom no-top" id="content">
        <div id="top"></div>

        <!-- section begin -->
        <section id="subheader" data-bgimage="url('theme/images/background/5.png') bottom" style="background: url({{asset('theme/images/background/5.png')}}) center bottom / cover;">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>Gallery</h1>
                                    <p>Our best moments</p>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->


        <section class="no-top pos-top relative">
            <div class="container">
                <div class="row">
                    @foreach ($gallery as $image)
                            <div class="col-md-6 mb30">
                                <div class="de-image-hover rounded">
                                    <a href="{{url('/').$image->image}}" class="image-popup">
                                            <span class="dih-title-wrap">
                                                <span class="dih-title">{{$image->title}}</span>
                                            </span>
                                        <span class="dih-overlay"></span>
                                        <div class="post-image">
                                        <img src="{{url('/').$image->image}}" class="img-fluid" alt="">
                                        <div class="post-info">
                                            <div class="outter">
                                                <span class="post-title">{{$image->title}}</span>
                                                <span class="post-date " style="float:right">{{$image->updated_at->diffForHumans()}}</span>
                                            </div>
                                        </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                </div>

            </div>

        </section>

        <section class="pt60 pb60 bg-color-2 text-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8 mb-sm-30 text-lg-left text-sm-center bg-accent-1">
                        <h3 class="no-bottom">Awesomeness begin here. Are you ready?</h3>
                    </div>

                    <div class="col-md-4 text-lg-right text-sm-center">
                        <a href="{{route('home')}}" class="btn-custom capsule med">Let's do it!</a>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection

<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')

@endsection
<!-- END: Page JS-->
