@extends('theme.layouts.layoutMaster')
@section('title','Timeline')
@section('content')
@include('theme.partials.hero',['title'=>$data_timeline->title,'sub'=>$data_timeline->description])
<section class="bd-section"><div class="container"><div class="bd-timeline">
    @foreach ($data_timeline->timeline as $t)
    <div class="bd-tl-item" data-reveal><span class="bd-eyebrow">{{ $t->date }}</span><h4>{{ $t->title }}</h4><p>{{ $t->description }}</p></div>
    @endforeach
</div></div></section>
@endsection
