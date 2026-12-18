@extends('theme.layouts.layoutMaster')
@section('title', 'Home')

@section('content')
@php
    $list = function ($csv) { return array_filter(explode(',', $csv ?? ''), function ($i) { return strlen($i) > 10; }); };
    $subtitles = collect(optional($header_data)->subtitle)->pluck('value')->filter()->values();
    $testimonials = [
        ['Anower Hossin', 'CEO, HTNCR', 'Great support, like i have never seen before. Thanks to the support team, they are very helpfull. This company provide customers great solution, that makes them best.'],
        ['Lokman Hossin', 'CEO, Typre Express BD', 'They are helpful to us. We can contact them any time that makes us assume business plate farm. Thanks all to BDIT.'],
        ['Kabir Uddin', 'Founder member, ASCR', 'BDIT support US great, like i have never seen before. Thanks to the support team, they are very helpfull. This company provide customers great solution, that makes them best.'],
        ['Nakibuzzaman', 'Founder, BMSCH', 'Very Helpful, mind-blowing work. Thanks to the support team, they are very cooperative with us. This company provide customers great solution, that makes them best.'],
    ];
@endphp

<section class="bd-hero">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <span class="bd-eyebrow"><i class="bd-dot"></i> Software &amp; IT solutions, Bangladesh</span>
                <h1>{{ optional($header_data)->title ?? 'Software that grows your business' }}</h1>
                @if ($subtitles->count())
                    <div class="bd-type" data-words='@json($subtitles)'>{{ $subtitles[0] }}</div>
                @endif
                <p class="lead">{{ optional($header_data)->description }}</p>
                <div class="bd-actions">
                    <a class="bd-btn" href="{{ route('contact.us') }}">Start a project &rarr;</a>
                    <a class="bd-btn bd-btn-glass" href="{{ route('feature') }}">Explore services</a>
                </div>
                <div class="bd-chips">@foreach (['Hospital','Diagnostic','LIS','e-Prescription','Pharmacy & POS','School','HL7 / ASTM','Mirth Connect'] as $c)<span>{{ $c }}</span>@endforeach</div>
                <ul class="bd-trust">
                    <li>&#10003; Custom built</li><li>&#10003; Secure &amp; scalable</li><li>&#10003; 24/7 support</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="bd-frame">
                    <div class="bd-slides">
                        @foreach ($list(optional($header_data)->image) as $image)
                            <img class="{{ $loop->first ? 'on' : '' }}" src="{{ url($image) }}" alt="">
                        @endforeach
                    </div>
                    <span class="bd-float f1"><b>Live</b> projects delivered</span>
                    <span class="bd-float f2"><b>24/7</b> support</span>
                </div>
            </div>
        </div>
    </div>
</section>

@if (get_static_option('home_counter_section') == 'on' && $counter_data)
<section class="bd-stats">
    <div class="container">
        <div class="row bd-stats-card">
            @foreach ($counter_data as $counter)
                <div class="col-6 col-lg-3 py-2"><strong>{{ $counter->value }}</strong><span>{{ $counter->title }}</span></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bd-section" id="solutions">
    <div class="container">
        <div class="bd-head" data-reveal><span class="bd-eyebrow">Our solutions</span><h2>Custom software for healthcare, business and education</h2><p>Ready platforms we have built and run in production, tailored to each client.</p></div>
        @php
            $tabs = [
                'Healthcare' => [['fa-hospital-o','Hospital management','Admission, discharge, wards, billing, pharmacy and reports in one system.'],['fa-stethoscope','Doctor chamber','Appointments, patient history and fast digital prescriptions.'],['fa-heartbeat','Diagnostic center','Test catalog, sample tracking, reporting and collection counters.']],
                'Laboratory (LIS)' => [['fa-flask','Laboratory information system','Orders, sample barcodes, result entry, validation and printable reports.'],['fa-exchange','Analyzer integration','Two-way ASTM, HL7 and serial connections through an integration engine.'],['fa-mobile','Reports anywhere','Secure web, SMS and print delivery to patients and doctors.']],
                'Business' => [['fa-shopping-cart','Store &amp; POS','Sales, purchase, stock, multi-branch and accounting.'],['fa-phone','Call center &amp; PBX','Softphone, queues, call logs and CRM links.'],['fa-bar-chart','ERP &amp; accounting','Finance, inventory and reporting that fit how you operate.']],
                'Education' => [['fa-graduation-cap','School management','Admission, attendance, fees, exams, results and parent portal.'],['fa-users','Student &amp; staff portals','Role-based access with notices, routines and messaging.'],['fa-file-text-o','Results &amp; certificates','Automatic mark sheets, report cards and printable documents.']],
            ];
        @endphp
        <div class="bd-tabs" data-reveal>
            <div class="bd-tablist" role="tablist">
                @foreach (array_keys($tabs) as $i => $name)<button type="button" role="tab" class="{{ $i == 0 ? 'on' : '' }}" data-tab="{{ $i }}">{{ $name }}</button>@endforeach
            </div>
            @foreach ($tabs as $name => $cards)
                <div class="bd-tabpane {{ $loop->first ? 'on' : '' }}" data-pane="{{ $loop->index }}">
                    <div class="bd-grid">
                        @foreach ($cards as [$ic,$t,$d])
                            <article class="bd-card"><div class="bd-icon"><i class="fa {{ $ic }}"></i></div><h4>{!! $t !!}</h4><p>{!! $d !!}</p><a class="bd-more" href="{{ route('contact.us') }}">Request a demo &rarr;</a></article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bd-section bd-dark">
    <div class="container">
        <div class="bd-head" data-reveal><span class="bd-eyebrow">Connected by design</span><h2>From the analyzer to the doctor, in real time</h2><p>Results move automatically from lab machines into your LIS, then straight to the doctor chamber and the patient.</p></div>
        @include('theme.partials.dataflow')
    </div>
</section>

@if (get_static_option('home_creative_section') == 'on' && $creative_data)
<section class="bd-section">
    <div class="container">
        <div class="row align-items-center bd-split">
            <div class="col-lg-6 mb-4 text-center" data-reveal>
                @if ($creative_data->main_image)<img class="bd-media" src="{{ url($creative_data->main_image) }}" alt="">@endif
            </div>
            <div class="col-lg-5 offset-lg-1" data-reveal>
                <h2>{{ $creative_data->title }}</h2>
                <p class="lead">{{ $creative_data->description }}</p>
                @if ($creative_data->btn)<a class="bd-btn" href="{{ $creative_data->link }}">{{ $creative_data->btn }}</a>@endif
            </div>
        </div>
    </div>
</section>
@endif

@if (get_static_option('home_services_section') == 'on' && $feature_service->count())
<section class="bd-section bd-soft">
    <div class="container">
        <div class="bd-head" data-reveal>
            <span class="bd-eyebrow">{{ optional($services_data)->title ?? 'Services' }}</span>
            <h2>{{ optional($services_data)->subtitle }}</h2>
            <p>{{ optional($services_data)->description }}</p>
        </div>
        <div class="bd-grid">
            @foreach ($feature_service as $service)
                <div data-reveal>
                    <article class="bd-card">
                        <div class="bd-icon"><i class="{{ $service->icon }}"></i></div>
                        <h4>{{ $service->title }}</h4>
                        <p>{{ $service->excerpt }}</p>
                        <a class="bd-more" href="{{ route('service.single', $service->slug) }}">Learn more &rarr;</a>
                    </article>
                </div>
            @endforeach
        </div>
        @if (optional($services_data)->btn)
            <div class="text-center mt-5"><a class="bd-btn" href="{{ $services_data->link }}">{{ $services_data->btn }}</a></div>
        @endif
    </div>
</section>
@endif

@if (get_static_option('home_data_security_section') == 'on')
    @if ($feature_news->count())
    <section class="bd-section">
        <div class="container">
            <div class="bd-head" data-reveal><span class="bd-eyebrow">Highlights</span><h2>What we are building</h2></div>
            <div class="bd-grid">
                @foreach ($feature_news as $news)
                    <div data-reveal>
                        <article class="bd-card">
                            @if ($news->image)<img class="bd-thumb" src="{{ url($news->image) }}" alt="">@endif
                            <h4>{{ $news->title }}</h4>
                            <p>{{ $news->excerpt }}</p>
                            <a class="bd-more" href="{{ route('news.single', $news->slug) }}">Read more &rarr;</a>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    @if (count($list(optional($client_data)->image)))
    <section class="pb-5 pt-4">
        <div class="container text-center">
            <p class="mb-4 font-weight-bold">Trusted by our clients</p>
            <div class="bd-logos">
                @foreach ($list($client_data->image) as $image)
                    <img src="{{ url($image) }}" alt="Client logo" loading="lazy">
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endif

@if (get_static_option('home_testimonial_section') == 'on')
<section class="bd-section bd-soft">
    <div class="container">
        <div class="bd-head" data-reveal><span class="bd-eyebrow">Testimonials</span><h2>What our clients say</h2></div>
        <div class="bd-grid bd-testimonials">
            @foreach ($testimonials as [$name, $role, $quote])
                <div data-reveal>
                    <figure class="bd-card m-0">
                        <blockquote class="border-0 p-0"><p>&ldquo;{{ $quote }}&rdquo;</p></blockquote>
                        <figcaption class="d-flex align-items-center mt-auto">
                            <span class="bd-avatar mr-3">{{ substr($name, 0, 1) }}</span>
                            <span><strong class="d-block text-dark">{{ $name }}</strong>{{ $role }}</span>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bd-section">
    <div class="container">
        <div class="bd-head" data-reveal><span class="bd-eyebrow">Why Bit Dream IT</span><h2>A technology partner you can rely on</h2><p>We combine engineering depth with responsive, human support.</p></div>
        <div class="bd-grid bd-why">
            @foreach ([['fa-code','Custom software','Built around how your business actually works, not the other way round.'],['fa-shield','Secure by design','Role-based access, backups and hardened hosting from day one.'],['fa-bolt','Fast delivery','Short iterations and clear milestones so you see progress early.'],['fa-headphones','Real support','Reach a real engineer any time, with a team that knows your system.']] as [$ic,$t,$d])
                <div data-reveal><div class="bd-card"><div class="bd-icon"><i class="fa {{ $ic }}"></i></div><h4>{{ $t }}</h4><p>{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="bd-section bd-dark">
    <div class="container">
        <div class="bd-head" data-reveal><span class="bd-eyebrow">How we work</span><h2>From idea to launch in four steps</h2></div>
        <div class="bd-steps">
            @foreach ([['Discover','We learn your goals, users and constraints.'],['Design','Clear flows and interfaces you approve first.'],['Develop','Iterative builds with regular demos.'],['Deploy','Launch, train your team and keep supporting.']] as $i => [$t,$d])
                <div class="bd-step" data-reveal><span>0{{ $i + 1 }}</span><h4>{{ $t }}</h4><p>{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="bd-section">
    <div class="container">
        <div class="bd-cta" data-reveal>
            <h2>Have a project in mind?</h2>
            <p>Tell us what you need and our team will get back to you.</p>
            <a class="bd-btn bd-btn-ghost" href="{{ route('contact.us') }}">Contact us</a>
        </div>
    </div>
</section>
@endsection

@section('page-scripts')
<script>
(function () {
    var t = document.querySelector('.bd-type'), i = 0, n = 0;
    if (t) {
        var words = JSON.parse(t.dataset.words);
        setInterval(function () {
            t.style.opacity = 0;
            setTimeout(function () { t.textContent = words[i = (i + 1) % words.length]; t.style.opacity = 1; }, 350);
        }, 3200);
    }
    var s = document.querySelectorAll('.bd-slides img');
    if (s.length > 1) setInterval(function () {
        s[n].classList.remove('on');
        s[n = (n + 1) % s.length].classList.add('on');
    }, 4500);
})();
    document.querySelectorAll('.bd-tablist button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.bd-tablist button,.bd-tabpane').forEach(function (e) { e.classList.remove('on'); });
            b.classList.add('on');
            document.querySelector('[data-pane="' + b.dataset.tab + '"]').classList.add('on');
        });
    });
    var term = document.getElementById('bdTerm');
    if (term) {
        var L = ['ASTM  hematology analyzer -> engine  frame received', 'HL7   engine -> LIS  ORU^R01 result posted', 'LIS   sample verified by technologist', 'LIS   report ready, doctor notified', 'SMS   report link sent to patient', 'RX    prescription saved in doctor chamber', 'POS   invoice paid, stock updated'], n = 0;
        var tick = function () {
            var d = new Date(), t = d.toTimeString().slice(0, 8), r = document.createElement('div');
            r.innerHTML = '<span>' + t + '</span> ' + L[n++ % L.length];
            term.appendChild(r);
            while (term.children.length > 6) term.removeChild(term.firstChild);
        };
        tick(); setInterval(tick, 1400);
    }
</script>
@endsection
