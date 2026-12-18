@extends('theme.layouts.layoutMaster')
@section('title','FAQs')
@section('content')
@include('theme.partials.hero',['title'=>$data_faqs->title,'sub'=>$data_faqs->description])
<section class="bd-section"><div class="container"><div class="row"><div class="col-lg-8 offset-lg-2">
    @include('theme.partials.faq',['id'=>'faqs','faqs'=>$data_faqs->faqs])
</div></div></div></section>
@include('theme.partials.call')
@include('theme.partials.stats')
@endsection
