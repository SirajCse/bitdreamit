
@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Services |')

{{-- vendor styles --}}
@section('vendor-styles')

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
                        <span>Services</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section-->
        <div class="section page-content-first">
            <div class="container">
                <div class="text-center mb-2  mb-md-3 mb-lg-4">
                    <div class="h-sub theme-color">What We Offer</div>
                    <h1>Our Services</h1>
                    <div class="h-decor"></div>
                    <div class="text-center mt-4">
                        <p>Patients receive comprehensive care from expert medical teams that focus not only on specific diseases and disorders,<br>
                            but also on caring for the whole person</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row col-equalH">
                    @foreach ($services as $key=>$value)
                        @php
                            $data=explode ("$%?$", $key)
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="service-card">
                                <div class="service-card-photo">
                                    <img src="{{$data[3]}}" class="img-fluid" alt="">
                                </div>
                                <h5 class="service-card-name">{{$data[0]}}</h5>
                                <div class="h-decor"></div>
                                <p> {{$data[2]}}</p>
                                <ul class="marker-list-md-line">
                                    @foreach ($value as $item)
                                        <li><a href="{{route('service.page',$item->slug)}}">{{$item->title}}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
        <!--//section-->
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


