@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Galary')

{{-- vendor styles --}}
@section('vendor-styles')
    <link href="{{asset('frontend/vendor/twentytwenty/twentytwenty.css')}}" rel="stylesheet">
@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

@section('content')
    <div class="page-content">

        <!--quick links-->
    @include('frontend.header.quick-link')
    <!--//quick links-->
        <!--section-->
        <div class="section mt-0">
            <div class="breadcrumbs-wrap">
                <div class="container">
                    <div class="breadcrumbs">
                        <a href="{{route('home')}}">Home</a>
                        <span>Smiles Gallery</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section page-content-first">
            <div class="container">
                <div class="text-center mb-2  mb-md-3 mb-lg-4">
                    <div class="h-sub theme-color">Our Clients Stories</div>
                    <h1>Smiles Gallery</h1>
                    <div class="h-decor"></div>
                </div>
            </div>
            <div class="container">
                <div class="text-center mb-3 mb-md-4 max-900">
                    <p>We love to see our patients smile! Here are some of our best before-and-after pictures,<br>all in
                        one fantastic Smile Gallery</p>
                </div>
                <div class="filters-by-category mb-2 mb-lg-4">
                    <ul class="option-set justify-content-center" data-option-key="filter">
                        <li><a href="#filter" data-option-value="*" class="selected">All</a></li>
                        @foreach ($gallery as $title => $item)
                            <li><a href="#filter" data-option-value=".category{{$loop->index}}">{{$title}}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="gallery-wrap">
                    <div class="loading-content">
                        <div class="inner-circles-loader"></div>
                    </div>
                    <div class="gallery-smiles gallery-isotope" id="gallery">
                        @foreach ($gallery as $title => $item)
                            @php $catIndex=$loop->index@endphp
                            @foreach ($item as  $image)
                                <div class="gallery-item {{--doctor-box--}} category{{$catIndex}} ">
                                    <div class="card">
                                        <img class="card-img-top " src="{{url('/').$image->image}}" alt="" title="{{$image->title}}"/>
                                        <div class="add-overlay">{{$image->title}} ({{$image->created_at->diffForHumans()}})</div>
                                    </div>

                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
        <!--//section-->
        <!--section call us-->
        <div class="section mt-5">
            <div class="container">
                <div class="banner-call">
                    <div class="row no-gutters">
                        <div class="col-md-7 d-flex align-items-center">
                            <div class="text-center w-100">
                                <h2>Want the Same <span class="theme-color">Wonderful Smile?</span></h2>
                                <div class="h-decor"></div>
                                <p class="mt-sm-1 mt-lg-4 text-left text-sm-center">We provide advanced, trusted dental
                                    care delivered by a dedicated team in our modern practice.</p>
                                <div class="mt-2 mt-lg-4 text-center">
                                    <a href="#" class="banner-call-phone"><i
                                            class="icon-telephone"></i>{{get_static_option('contact_mobile_1')}}</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 col-lg-5 mt-3 mt-md-0 text-center text-lg-left">
                            <img class="p-1" src="{{asset('frontend/images/content/banner-callus-2.jpg')}}" alt=""
                                 class="shift-right">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--section call us-->
    </div>
@endsection

<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')

    <script src="{{asset('frontend/vendor/twentytwenty/jquery.event.move.js')}}"></script>
    <script src="{{asset('frontend/vendor/twentytwenty/jquery.twentytwenty.js')}}"></script>
    <script src="{{asset('frontend/vendor/isotope/isotope.pkgd.min.js')}}"></script>
@endsection
<!-- END: Page JS-->

