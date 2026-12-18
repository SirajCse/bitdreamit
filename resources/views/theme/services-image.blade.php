@extends('theme.layouts.layoutMaster')
@section('title','Services')
@section('content')
@include('theme.partials.hero',['title'=>'Our Services','sub'=>'Solutions built for your business'])
<section class="bd-section"><div class="container"><div class="bd-grid">
    @foreach ($services as $s)
    <div data-reveal><article class="bd-card">
        <img class="bd-thumb" src="{{ url($s->image) }}" alt="" loading="lazy">
        <h4>{{ $s->title }}</h4><p>{{ $s->excerpt }}</p>
        <a class="bd-more" href="{{ route('service.single',$s->slug) }}">Learn more &rarr;</a>
    </article></div>
    @endforeach
</div></div></section>
@include('theme.partials.cta')
@endsection
