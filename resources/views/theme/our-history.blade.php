@extends('theme.layouts.layoutMaster')
@section('title','Our History')
@section('content')
@include('theme.partials.hero',['title'=>$data_history->title,'sub'=>$data_history->description])
<section class="bd-section"><div class="container"><div class="bd-timeline">
    @foreach ($data_history->histories as $h)
    <div class="bd-tl-item" data-reveal>
        <span class="bd-eyebrow">{{ $h->date }}</span><h4>{{ $h->title }}</h4><p>{{ $h->description }}</p>
        @if (!empty($h->image))<img class="bd-media mt-2" src="{{ $h->image }}" alt="" loading="lazy">@endif
    </div>
    @endforeach
</div></div></section>
@include('theme.partials.cta')
@endsection
