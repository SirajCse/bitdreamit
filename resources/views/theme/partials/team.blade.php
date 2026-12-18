<div class="bd-grid bd-team">
    @foreach ($teams as $m)
        <div data-reveal>
            <article class="bd-card text-center">
                <img class="bd-avatar-lg" src="{{ url($m->profile_image) }}" alt="{{ $m->name }}" loading="lazy">
                <h4>{{ $m->name }}</h4>
                <p class="mb-2">{{ $m->designation }}</p>
                <div>@foreach (array_filter(explode(',', $m->area_of_expertise)) as $e)<span class="bd-tag">{{ ucwords(trim($e)) }}</span>@endforeach</div>
            </article>
        </div>
    @endforeach
</div>
