<footer class="bd-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                @if ($logo = get_static_option('footer_logo_image'))
                    <img src="{{ $logo }}" alt="Bit Dream IT" class="mb-3" style="max-height:48px">
                @else
                    <h5>Bit Dream IT</h5>
                @endif
                {!! get_static_option('footer_about_information') !!}
            </div>
            <div class="col-6 col-lg-2 mb-4">
                <h5>Company</h5>
                <ul>
                    @foreach (['About Us' => 'about.us', 'Our Team' => 'our.team', 'Our History' => 'our.history', 'Careers' => 'careers'] as $label => $name)
                        <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-2 mb-4">
                <h5>Explore</h5>
                <ul>
                    @foreach (['Services' => 'feature', 'News' => 'news', 'Gallery' => 'gallery', 'FAQs' => 'faq'] as $label => $name)
                        <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-4 mb-4">
                <h5>Get in touch</h5>
                <ul>
                    @if ($v = get_static_option('contact_address'))<li>{{ $v }}</li>@endif
                    @if ($v = get_static_option('contact_phone'))<li><a href="tel:{{ $v }}">{{ $v }}</a></li>@endif
                    @if ($v = get_static_option('contact_email'))<li><a href="mailto:{{ $v }}">{{ $v }}</a></li>@endif
                </ul>
            </div>
        </div>
        <div class="bd-bottom d-flex flex-wrap justify-content-between align-items-center">
            <span>&copy; {{ date('Y') }} Bit Dream IT. All rights reserved.</span>
            <div class="bd-social">
                @foreach (['facebook' => 'facebook', 'twitter' => 'twitter', 'linkedin' => 'linkedin', 'instagram' => 'instagram'] as $key => $icon)
                    @if ($url = get_static_option("social_contact_$key"))
                        <a href="{{ $url }}" aria-label="{{ ucfirst($key) }}" target="_blank" rel="noopener"><i class="fa fa-{{ $icon }}"></i></a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</footer>
