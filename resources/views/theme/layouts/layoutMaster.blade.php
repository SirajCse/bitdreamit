<!DOCTYPE html>
<html lang="{{ session('locale', 'en') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Software Solutions') | Bit Dream IT</title>
    <meta name="description" content="Bit Dream IT is a software solution and distribution firm: app and web development, ERP, CRM, accounting, school and shop management software, and web hosting.">
    <meta property="og:title" content="Start Your Business With Bit Dream IT">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Bit Dream IT">
    <link rel="shortcut icon" href="{{ asset('backend/images/ico/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    @foreach (['bootstrap.min', 'animate', 'owl.carousel', 'owl.theme', 'owl.transitions', 'magnific-popup', 'jquery.countdown', 'style', 'colors/scheme-01', 'coloring'] as $css)
        <link rel="stylesheet" href="{{ asset("theme/css/$css.css") }}">
    @endforeach
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    @yield('vendor-styles')
    @yield('page-styles')
    <link rel="stylesheet" href="{{ asset('theme/css/modern.css') }}">
</head>
<body>
<div id="wrapper">
    @include('theme.layouts.header')
    <main>@yield('content')</main>
    @include('theme.layouts.footer')
</div>
@include('theme.layouts.scripts')
<script>
(function () {
    var h = document.querySelector('.bd-header');
    var scroll = function () { h.classList.toggle('is-scrolled', window.scrollY > 10); };
    addEventListener('scroll', scroll, {passive: true});
    scroll();
    h.querySelector('.bd-toggle').addEventListener('click', function () {
        this.setAttribute('aria-expanded', h.classList.toggle('is-open'));
    });
    document.querySelectorAll('.bd-faq-q').forEach(function (b) {
        b.addEventListener('click', function () {
            var it = b.parentNode, open = it.classList.toggle('open');
            b.setAttribute('aria-expanded', open);
        });
    });
    var els = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) return;
    document.documentElement.classList.add('bd-js');
    setTimeout(function () { els.forEach(function (e) { e.classList.add('in'); }); }, 2500);
    var io = new IntersectionObserver(function (list) {
        list.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
    }, {threshold: .12});
    els.forEach(function (e) { io.observe(e); });
})();
</script>
</body>
</html>
