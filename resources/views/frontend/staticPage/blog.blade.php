@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','List of all Blog Post')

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
                        <span>Blog</span>
                    </div>
                </div>
            </div>
        </div>
        <!--//section-->
        <!--section-->
        <div class="section page-content-first">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 aside">
                        <div class="blog-posts">
                            @foreach ($all_blogs as $data)
                                <div class="blog-post">
                                    <div class="blog-post-info">
                                        <div class="post-date">{{$data->created_at->format('d')}}<span>{{$data->created_at->format('M,y')}}</span></div>
                                        <div>
                                            <h2 class="post-title">
                                                <a href="{{url('/').'/blog/'.$data->slug}}">{{$data->title}}</a>
                                            </h2>
                                            <div class="post-meta">
                                                <div class="post-meta-author">by <a href="{{route('blog.post.author',$data->user->username)}}"><i>{{$data->user->username}}</i></a></div>
                                                <div class="post-meta-social">
                                                    <a href="#"><i class="icon-facebook-logo"></i></a>
                                                    <a href="#"><i class="icon-twitter-logo"></i></a>
                                                    <a href="#"><i class="icon-google-logo"></i></a>
                                                    <a href="#"><i class="icon-instagram"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="post-image">
                                        <a href="{{url('/').'/blog/'.$data->slug}}"><img src="{{asset($data->image)}}" height="453px" width="800px" alt=""></a>
                                    </div>
                                    <div class="post-teaser">{{$data->excerpt}}</div>
                                    <div class="mt-3 mt-lg-4"><a href="{{url('/').'/blog/'.$data->slug}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
                                </div>
                            @endforeach


                        </div>
                        <div class="clearfix"></div>
                        {{--<ul class="pagination justify-content-center">
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><span class="page-link">...</span></li>
                            <li class="page-item"><a class="page-link" href="#">15</a></li>
                        </ul>--}}
                    </div>
                    <div class="col-lg-3 aside-left mt-5 mt-lg-0">
                        @include('frontend.layouts.sidebar')
                    </div>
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

