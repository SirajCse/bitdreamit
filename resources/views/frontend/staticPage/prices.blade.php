@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Price Plane List | Offer List ')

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
                        <a href="{{route('services')}}">Services</a>
                        <span>Prices</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section prices-->
        <div class="section page-content-first">
            <div class="container">
                <div class="text-center mb-2 mb-md-3 mb-lg-4">
                    <div class="h-sub theme-color">Our clinic fees</div>
                    <h1>Dental Service Prices</h1>
                    <div class="h-decor"></div>
                </div>
            </div>
            <div class="container">
                <div class="text-center mb-3 mb-md-4 max-900">
                    <p>This chart is for example comparison purposes ONLY. Fees are subject to change. Each patient’s total cost of care will vary, and your provider will advise you on the best procedures for your needs.</p>
                </div>
                <div class="nav nav-pills justify-content-center" role="tablist">
                    @foreach ($all_price_plan as $key => $value)
                        <a class="nav-link @if ($loop->first) active @endif" data-toggle="pill" href="#tab-{{$loop->index}}" role="tab" aria-expanded="true">{{$key}}</a>
                    @endforeach
                </div>
                <div id="tab-content" class="tab-content mt-3 mt-md-4">
                    @foreach ($all_price_plan as $item => $data)
                        <div id="tab-{{$loop->index}}" class="tab-pane @if ($loop->first)  fade show active @endif" role="tabpanel">
                            <div class="table-scroll">
                                <div class="table-wrap">
                                    <table class="table price-table js-fixed-table">
                                        <tr>
                                            <th class="fixed-side">Treatment Types</th>
                                            <th>Unit</th>
                                            <th>Price(USD) </th>
                                            <th># of Visits</th>
                                        </tr>
                                        @foreach ($data as $tr)
                                            <tr>
                                                <td class="fixed-side">{{$tr->title}}</td>
                                                <td>{{$tr->type}}</td>
                                                <td> @if ($tr->price==0) Free @else {{$tr->price}}  @endif</td>
                                                <td> 1</td>
                                            </tr>
                                        @endforeach

                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="mt-2 p-sm">* All prices below are given in BD Taka</p>
            </div>
            <!--//section-->
        </div>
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

