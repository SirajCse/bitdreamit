@extends('theme.layouts.layoutMaster')
@section('title','Pricing Plans')
@section('content')
@include('theme.partials.hero',['title'=>'Pricing Plans','sub'=>"We are helpful with your client's needs"])
@foreach ($all_price_plan as $plan)
@php
    $t = json_decode($plan->title); $p = json_decode($plan->price); $n = json_decode($plan->note); $info = json_decode($plan->info) ?: [];
@endphp
<section class="bd-section {{ $loop->even ? 'bd-soft' : '' }}"><div class="container">
    <div class="bd-head" data-reveal><span class="bd-eyebrow">Pricing</span><h2>{{ $plan->service_title }}</h2></div>
    <div class="row justify-content-center"><div class="col-lg-5 col-md-8" data-reveal>
        <div class="bd-card bd-price">
            <h4>{{ $t->basic_title ?? '' }}</h4>
            <p>{{ $n->basic_note ?? '' }}</p>
            <div class="bd-amount">{{ $p->basic_monthly ?? '' }}<small> / month</small></div>
            @if (!empty($p->basic_yearly))<p class="mb-3">{{ $p->basic_yearly }} / year</p>@endif
            <ul class="bd-list bd-checks">
                @foreach ($info as $i)
                    <li class="{{ is_null($i->basic_info ?? null) ? 'off' : '' }}">{{ $i->basic_info ?? $i->premium_info ?? $i->business_info ?? '' }}</li>
                @endforeach
            </ul>
            <a class="bd-btn text-center mt-auto" href="{{ route('contact.us') }}">Get started</a>
        </div>
    </div></div>
</div></section>
@endforeach
@include('theme.partials.cta')
@endsection
