@extends('theme.layouts.layoutMaster')
@section('title',$news->title)
@section('content')
@include('theme.partials.hero',['title'=>$news->title,'sub'=>$news->created_at->format('d M Y')])
<section class="bd-section"><div class="container"><div class="row">
    <div class="col-lg-8 mb-5">
        <img class="bd-media mb-4 w-100" src="{{ url($news->image) }}" alt="">
        <div class="bd-article">{!! $news->content !!}</div>
    </div>
    <aside class="col-lg-4"><div class="bd-card mb-4"><h5>Recent posts</h5><ul class="bd-list">
        @foreach ($recent as $r)<li><a href="{{ route('news.single',$r->slug) }}">{{ Str::limit($r->title,45) }}</a><small class="d-block">{{ $r->created_at->diffForHumans() }}</small></li>@endforeach
    </ul></div>
    @if ($news->tags->count())<div class="bd-card mb-4"><h5>Tags</h5><div>
        @foreach ($news->tags->pluck('name','slug') as $slug=>$name)<a class="bd-tag" href="{{ route('news').'?term='.$slug }}">{{ $name }}</a>@endforeach
    </div></div>@endif
    <div class="bd-card"><h5>Archives</h5><ul class="bd-list">
        @foreach ($archives as $a)<li><a href="{{ route('news',['month'=>$a->month,'year'=>$a->year]) }}">{{ month_name($a->month).' '.$a->year }}</a> <span class="bd-tag">{{ $a->post_count }}</span></li>@endforeach
    </ul></div></aside>
</div></div></section>
@endsection
