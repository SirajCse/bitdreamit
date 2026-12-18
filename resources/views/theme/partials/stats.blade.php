@if (!empty($counter_data))
<section class="bd-stats"><div class="container"><div class="row">
    @foreach ($counter_data as $c)<div class="col-6 col-lg-3 py-2"><strong>{{ $c->value }}</strong><span>{{ $c->title }}</span></div>@endforeach
</div></div></section>
@endif
