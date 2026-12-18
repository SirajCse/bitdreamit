@extends('theme.layouts.layoutMaster')
@section('title',$service->title)
@section('content')
@include('theme.partials.hero',['title'=>$service->title,'sub'=>$service->subtitle])
<section class="bd-section"><div class="container">
    <div class="text-center mb-5" data-reveal><img class="bd-media" style="max-height:420px" src="{{ url($service->image) }}" alt=""></div>
    <div class="bd-head"><h2>Benefits of {{ $service->title }}</h2></div>
    <div class="bd-grid">
        @foreach (json_decode($service->benefits) ?: [] as $b)
        <div data-reveal><div class="bd-card"><div class="bd-icon"><i class="{{ $b->icon }}"></i></div><h4>{{ $b->title }}</h4>@if (!empty($b->description))<p>{{ $b->description }}</p>@endif</div></div>
        @endforeach
    </div>
</div></section>
@if ($faqs = json_decode($service->faqs))
<section class="bd-section bd-soft"><div class="container"><div class="row"><div class="col-lg-8 offset-lg-2">
    <div class="bd-head"><h2>{{ $service->title }} FAQ</h2></div>
    @include('theme.partials.faq',['id'=>'svc-faq','faqs'=>$faqs])
</div></div></div></section>
@endif
@include('theme.partials.call')
@endsection
