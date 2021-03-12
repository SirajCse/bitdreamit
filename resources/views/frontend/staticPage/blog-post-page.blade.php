

@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Blog Post')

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
                        <div class="blog-post blog-post-single">
                            <div class="blog-post-info">
                                <div class="post-date">{{$blog_post->created_at->format('d')}}<span>{{$blog_post->created_at->format('M,y')}}</span></div>
                                <div>
                                    <h2 class="post-title">{{$blog_post->title}}</h2>
                                    <div class="post-meta">
                                        <div class="post-meta-author">by <a href="{{route('blog.post.author',$blog_post->user->username)}}"><i>{{$blog_post->user->name}}</i></a></div>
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
                                <img src="{{asset('frontend/images/blog/blog-post-img-1.jpg')}}" alt="">
                            </div>
                            <div class="post-text">
                                {{$blog_post->user->username}}
                                {!! $blog_post->content !!}
                            </div>
                            <ul class="tags-list">
                                @foreach ($blog_post->tags->pluck('name','slug') as $slug=>$name)
                                    <li><a href="{{route('blog.post.tag', $slug)}}">{{$name}}</a></li>
                                @endforeach

                            </ul>
                        </div>
                       {{-- <div class="comments-block mt-4 mt-lg-7">
                            <h3>One Comment</h3>
                            <div class="comment">
                                <div class="userpic d-none d-sm-block"><span class="icon icon-user"></span></div>
                                <div class="text">
                                    <div class="meta"><a href="#" class="meta-author"><b>Admin</b></a><span class="meta-date"><i class="icon icon-clock3"></i>17 Jan, 2018</span></div>
                                    <p>Make sure to replace your toothbrush every three months or when it begins to show wear, whichever comes first. </p>
                                    <a href="#" class="reply"><i class="icon-reply-black"></i>Reply</a>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix mt-3 mt-lg-4"></div>
                        <h3>Leave a Reply</h3>
                        <p>Your email address will not be published. Required fields are marked *</p>
                        <form class="contact-form mt-2 pb-0" id="reviewForm" method="post" novalidate="novalidate">
                            <div class="mt-0 row">
                                <div class="col-md-8">
                                    <label>Your name*</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                            </div>
                            <div class="mt-15 row">
                                <div class="col-md-8">
                                    <label>Email*</label>
                                    <input type="text" class="form-control" name="email">
                                </div>
                            </div>
                            <div class="mt-15 row">
                                <div class="col-md-10">
                                    <label>Message*</label>
                                    <textarea class="form-control" name="review"></textarea>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary"><i class="icon-right-arrow"></i><span>Leave a Reply</span><i class="icon-right-arrow"></i></button>
                            </div>
                        </form>--}}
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

