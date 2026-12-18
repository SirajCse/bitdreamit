@extends('theme.layouts.layoutMaster')
@section('title','News')
@section('content')
@include('theme.partials.hero',['title'=>'News','sub'=>'Latest updates from Bit Dream IT'])
<section class="bd-section"><div class="container"><div class="bd-grid">
    @forelse ($all_news as $n)
    <div data-reveal><article class="bd-card">
        <img class="bd-thumb" src="{{ url($n->image) }}" alt="" loading="lazy">
        <small class="mb-2">{{ optional($n->user)->name }} &middot; {{ $n->created_at->diffForHumans() }}</small>
        <h4><a href="{{ route('news.single',$n->slug) }}">{{ $n->title }}</a></h4>
        <p>{{ $n->excerpt }}</p>
        <a class="bd-more" href="{{ route('news.single',$n->slug) }}">Read more &rarr;</a>
    </article></div>
    @empty <p class="text-center w-100">No news found.</p>
    @endforelse
</div></div></section>
@endsection
