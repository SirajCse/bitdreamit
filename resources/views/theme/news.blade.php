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
        <section id="subheader" data-bgimage="url('theme/images/background/5.png') bottom">
            <div class="center-y relative text-center" data-scroll-speed="4">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <form action='blank.php' class="row" id='form_subscribe1' method="post" name="myForm">
                                <div class="col-md-12 text-center">
                                    <h1>News</h1>
                                    <p style="display:none">Awsome Page Teaser Here</p>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- section close -->


        <!-- section begin -->
        <section class="no-top">
            <div class="container">
                <div class="row">
                    @foreach ($all_news as $news)
                        <div class="col-lg-4 col-md-6 mb30 ">
                            <div class="bloglist item">
                                <div class="post-content">
                                    <div class="post-image">
                                        <img class="rounded mx-auto d-block" style="width: auto;height: 250px;align-content: center" alt="" src="{{asset(url('/').$news->image)}}">
                                        <div class="post-info">
                                            <div class="inner">
                                                <span class="post-author" >{{$news->user->name}}</span>
                                                <span class="post-date" style="float:right">{{$news->created_at->diffForHumans()}}</span>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="post-text">
                                        <h4><a href="{{route('news.single',$news->slug)}}">{{$news->title}}</a></h4>
                                        <p class="text-justify">{{$news->excerpt}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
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
    <script src="{{asset('frontend/vendor/twentytwenty/jquery.event.move.js')}}"></script>
    <script src="{{asset('frontend/vendor/twentytwenty/jquery.twentytwenty.js')}}"></script>
    <script src="{{asset('frontend/vendor/isotope/isotope.pkgd.min.js')}}"></script>
@endsection
<!-- END: Page JS-->
