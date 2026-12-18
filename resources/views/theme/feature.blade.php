@extends('theme.layouts.layoutMaster')
@section('title','Our Services')
@section('content')
@include('theme.partials.hero',['title'=>'Our Services','sub'=>'Solutions built for your business'])
<section class="bd-section"><div class="container"><div class="bd-grid">
    @foreach ($services as $s)
    <div data-reveal><article class="bd-card">
        <div class="bd-icon"><i class="{{ $s->icon }}"></i></div>
        <h4>{{ $s->title }}</h4><p>{{ $s->excerpt }}</p>
        <a class="bd-more" href="{{ route('service.single',$s->slug) }}">Learn more &rarr;</a>
    </article></div>
    @endforeach
</div></div></section>
@include('theme.partials.call')
@include('theme.partials.stats')
@endsection
