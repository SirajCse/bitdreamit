@extends('theme.layouts.layoutMaster')
@section('title','Gallery')
@section('content')
@include('theme.partials.hero',['title'=>'Gallery','sub'=>'Moments from our work'])
<section class="bd-section"><div class="container"><div class="bd-grid bd-gallery">
    @foreach ($gallery as $g)
    <a class="bd-shot" data-reveal href="{{ url($g->image) }}" target="_blank" rel="noopener">
        <img src="{{ url($g->image) }}" alt="{{ $g->title }}" loading="lazy"><span>{{ $g->title }}</span>
    </a>
    @endforeach
</div></div></section>
@include('theme.partials.cta')
@endsection
