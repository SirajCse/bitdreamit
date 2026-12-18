@extends('theme.layouts.layoutMaster')
@section('title','Our Team')
@section('content')
@include('theme.partials.hero',['title'=>'Our Team','sub'=>'Friendly people, serious engineering'])
<section class="bd-section"><div class="container">@include('theme.partials.team')</div></section>
@include('theme.partials.cta')
@endsection
