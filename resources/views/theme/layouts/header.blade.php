@php
    $menu = [
        'Home' => 'home',
        'Solutions' => '#solutions',
        'About' => 'about.us',
        'Company' => ['Our Team' => 'our.team', 'Our History' => 'our.history', 'Timeline' => 'timeline', 'FAQs' => 'faq', 'Careers' => 'careers'],
        'Services' => ['All Services' => 'feature', 'Service Images' => 'service.image', 'Pricing Plans' => 'pricing.plans'],
        'News' => 'news',
        'Intro' => 'intro',
        'Gallery' => 'gallery',
    ];
@endphp
<div class="bd-header">
    <div class="container bd-nav">
        <a class="bd-logo" href="{{ route('home') }}"><img src="{{ asset('theme/images/logo-1.png') }}" alt="Bit Dream IT"></a>
        <button class="bd-toggle" type="button" aria-label="Menu" aria-expanded="false">&#9776;</button>
        <ul class="bd-menu">
            @foreach ($menu as $label => $target)
                <li>
                    @if (is_array($target))
                        <button type="button">{{ $label }} &#9662;</button>
                        <ul>
                            @foreach ($target as $sub => $name)
                                <li><a href="{{ route($name) }}">{{ $sub }}</a></li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ $target[0] === '#' ? route('home').$target : route($target) }}" class="{{ request()->routeIs($target) ? 'active' : '' }}">{{ $label }}</a>
                    @endif
                </li>
            @endforeach
            <li><a class="bd-btn" href="{{ route('contact.us') }}">Contact Us</a></li>
        </ul>
    </div>
</div>
