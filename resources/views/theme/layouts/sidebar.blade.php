<div class="side-block">
    <form method="get" action="{{ route('blog') }}" class="content-search d-flex">
        <div class="input-wrap">
                <input type="text" class="form-control" placeholder="Search here..." value="{{ request('term') }}" name="term" title="Search text" required>
        </div>
        <button type="submit"><i class="icon-search"></i></button>
    </form>
</div>
<div class="side-block">
    <h3 class="side-block-title">Categories</h3>
    <ul class="categories-list">
        @foreach ($blog_category as $item)
            <li><a href="{{route('blog.post.category',$item->slug)}}">{{$item->name}}</a></li>
        @endforeach
    </ul>
</div>

<div class="side-block">
    <h3 class="side-block-title">Tags</h3>
    <ul class="tags-list">
        @foreach ($blog_tags as $item)
            <li><a href="{{route('blog.post.tag', $item->slug)}}">{{$item->name}}</a></li>
        @endforeach
    </ul>
</div>
<div class="side-block">
    <h3 class="side-block-title">Recent Posts</h3>
    @foreach ($all_blogs as $recent)
        <div class="blog-post post-preview">
            <div class="post-image">
                <a href="{{url('/').'/blog/'.$recent->slug}}"><img src="{{asset($recent->thumb())}}" height="71px" width="77" alt=""></a>
            </div>
            <div>
                <h4 class="post-title">
                    <a href="{{url('/').'/blog/'.$recent->slug}}">{{$recent->title}}</a></h4>
                <div class="post-meta">
                    <div class="post-meta-author text-nowrap">by <a href="#"><i>{{$recent->user->username}}</i></a></div>
                    <div class="post-meta-date text-nowrap"><i class="icon icon-clock3"></i>{{$recent->created_at->diffForHumans()}}</div>
                </div>
            </div>
        </div>
        @if ($loop->count>5)
            @break
        @endif
    @endforeach

</div>
<div class="side-block">
    <h3 class="side-block-title">Archives</h3>
    <ul class="marker-list-md">
        @foreach($archives as $archive)
            <li>
                <a href="{{ route('blog', ['month' => $archive->month, 'year' => $archive->year]) }}">
                    {{ month_name($archive->month) . " " . $archive->year }}
                </a>
                <span class="count">{{ $archive->post_count }}</span>
            </li>
        @endforeach
        {{--<li><a href="#">October 2017</a></li>
        <li><a href="#">November 2017</a></li>
        <li><a href="#">December 2017</a></li>
        <li><a href="#">January 2018</a></li>--}}
    </ul>
</div>
