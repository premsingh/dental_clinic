<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings['tagline'] ?? 'Thoughtful dental care at M Dental clinic.' }}">
    <title>@yield('title', $settings['brand_name'] ?? 'M Dental clinic')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <div class="topline">
        <div class="container topline-inner">
            <span>{{ $settings['tagline'] ?? 'Thoughtful dental care, centered around you.' }}</span>
            <span>
                @if(!empty($settings['phone']))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a>
                @else
                    Welcome to M Dental clinic
                @endif
            </span>
        </div>
    </div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="M Dental clinic home">
                <span class="brand-mark" aria-hidden="true">M<span>+</span></span>
                <span class="brand-name">{{ $settings['brand_name'] ?? 'M Dental clinic' }}<small>CARE THAT MAKES YOU SMILE</small></span>
            </a>
            <input class="nav-toggle" type="checkbox" id="nav-toggle" aria-label="Toggle navigation">
            <label class="nav-toggle-label" for="nav-toggle"><span></span><span></span><span></span><b>Menu</b></label>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('treatments') }}">Treatments</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('team') }}">Our team</a>
                <a href="{{ route('facilities') }}">Facilities</a>
                <a href="{{ route('gallery') }}">Gallery</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a class="button button-small" href="{{ route('booking.create') }}">Book a visit <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>

    @if(session('success') || $errors->any())
        <div class="container notice-wrap" role="status">
            @if(session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="notice notice-error">
                    <strong>Please check the form and try again.</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-about">
                <a class="brand brand-light" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">M<span>+</span></span>
                    <span class="brand-name">{{ $settings['brand_name'] ?? 'M Dental clinic' }}<small>CARE THAT MAKES YOU SMILE</small></span>
                </a>
                <p>{{ $settings['tagline'] ?? 'Thoughtful dental care, centered around you.' }}</p>
            </div>
            <div>
                <h3>Explore</h3>
                <a href="{{ route('about') }}">About us</a>
                <a href="{{ route('vision') }}">Our vision</a>
                <a href="{{ route('treatments') }}">Treatments</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('team') }}">Doctors & staff</a>
            </div>
            <div>
                <h3>Visit us</h3>
                @if(!empty($settings['address']))<p>{{ $settings['address'] }}</p>@else<p>Contact us for clinic location details.</p>@endif
                @if(!empty($settings['opening_hours']))<p>{{ $settings['opening_hours'] }}</p>@endif
                @if(!empty($settings['phone']))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a>@endif
                @if(!empty($settings['email']))<a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a>@endif
            </div>
            <div class="footer-action">
                <h3>Ready when you are</h3>
                <p>Request a visit and our team will be in touch to confirm.</p>
                <a class="button button-light" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© {{ date('Y') }} {{ $settings['brand_name'] ?? 'M Dental clinic' }}</span>
            <a href="{{ route('admin.login') }}">Admin</a>
        </div>
    </footer>
</body>
</html>
