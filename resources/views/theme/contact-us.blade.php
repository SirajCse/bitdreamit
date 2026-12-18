@extends('theme.layouts.layoutMaster')
@section('title', 'Contact Us')

@section('content')
<section id="subheader">
    <div class="container text-center">
        <h1>Contact Us</h1>
        <p>Do you have a question? Send us a message.</p>
    </div>
</section>

<section class="bd-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="bd-card">
                    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if (session('fail'))<div class="alert alert-danger">{{ session('fail') }}</div>@endif
                    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        @foreach (['name' => ['Your name', 'text'], 'email' => ['Your email', 'email'], 'subject' => ['Subject', 'text']] as $field => [$label, $type])
                            <label class="bd-field">{{ $label }}
                                <input type="{{ $type }}" name="{{ $field }}" class="form-control" value="{{ old($field) }}" required>
                            </label>
                        @endforeach
                        <label class="bd-field">Message
                            <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                        </label>
                        <button type="submit" class="bd-btn">Send message</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-5 mb-4">
                <div class="bd-card">
                    <h3 class="mb-4">Office</h3>
                    @foreach (['contact_address' => ['map-marker', ''], 'contact_phone' => ['phone', 'tel:'], 'contact_email' => ['envelope', 'mailto:']] as $key => [$icon, $scheme])
                        @if ($value = get_static_option($key))
                            <div class="d-flex align-items-center mb-3">
                                <span class="bd-icon mb-0 mr-3"><i class="fa fa-{{ $icon }}"></i></span>
                                @if ($scheme)<a href="{{ $scheme.$value }}">{{ $value }}</a>@else<span>{{ $value }}</span>@endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
