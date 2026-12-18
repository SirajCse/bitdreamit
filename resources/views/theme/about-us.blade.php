@extends('theme.layouts.layoutMaster')
@section('title','About Us')
@section('content')
@include('theme.partials.hero',['title'=>$header->title,'sub'=>$header->subtitle])
<section class="bd-section"><div class="container">
    <div class="row align-items-center mb-5">
        <div class="col-lg-5 mb-4" data-reveal><img class="bd-media" src="{{ url($header->image) }}" alt=""></div>
        <div class="col-lg-6 offset-lg-1" data-reveal>{!! $header->description !!}</div>
    </div>
</div></section>
<section class="bd-section bd-soft"><div class="container">
    <div class="bd-head" data-reveal><span class="bd-eyebrow">Team</span><h2>The people behind Bit Dream IT</h2></div>
    @include('theme.partials.team')
</div></section>
<section class="bd-section"><div class="container">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4" data-reveal>{!! $footer->description !!}</div>
        <div class="col-lg-5 offset-lg-1" data-reveal><img class="bd-media" src="{{ url($footer->image) }}" alt=""></div>
    </div>
</div></section>
@if ($client && count(array_filter(explode(',', $client->image ?? ''), fn($i)=>strlen($i)>10)))
<section class="pb-5"><div class="container text-center"><p class="font-weight-bold mb-4">Our clients</p><div class="bd-logos">
    @foreach (array_filter(explode(',', $client->image), fn($i)=>strlen($i)>10) as $img)<img src="{{ url($img) }}" alt="Client" loading="lazy">@endforeach
</div></div></section>
@endif
@include('theme.partials.cta')
@endsection
