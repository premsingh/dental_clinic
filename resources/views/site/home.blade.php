@extends('site.layout')

@section('title', ($settings['brand_name'] ?? 'M Dental clinic').' | Dental care centered around you')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> A warm welcome to {{ $settings['brand_name'] ?? 'M Dental clinic' }}</span>
                <h1>{{ $settings['hero_title'] }}</h1>
                <p class="hero-lead">{{ $settings['hero_text'] }}</p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="{{ route('services') }}">Explore our services <span aria-hidden="true">→</span></a>
                </div>
                <div class="hero-facts">
                    @foreach(['hero_fact_1', 'hero_fact_2', 'hero_fact_3'] as $fact)
                        @if(!empty($settings[$fact]))
                            <span><i aria-hidden="true">✓</i>{{ $settings[$fact] }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image-frame">
                    @if($gallery->first()?->image_path)
                        <img src="{{ asset('storage/'.$gallery->first()->image_path) }}" alt="{{ $gallery->first()->image_alt ?: $gallery->first()->title }}">
                    @else
                        <img src="{{ asset('images/amd-hero.webp') }}" alt="A welcoming dental clinic">
                    @endif
                    <div class="image-label"><span class="label-icon">✳</span><span><b>Care with a personal touch</b><small>Your smile, our shared priority</small></span></div>
                </div>
                <div class="hero-sticker" aria-hidden="true"><span>YOUR</span><b>SMILE<br>MATTERS</b><span>EVERY DAY</span></div>
                <span class="hero-orbit orbit-one" aria-hidden="true"></span>
                <span class="hero-orbit orbit-two" aria-hidden="true"></span>
            </div>
        </div>
        <div class="hero-bottom container">
            <span>GOOD CARE STARTS WITH GOOD CONVERSATION</span>
            <a href="#welcome">Scroll to explore <span aria-hidden="true">↓</span></a>
        </div>
    </section>

    <section class="welcome-section section-pad" id="welcome">
        <div class="container welcome-grid">
            <div class="section-kicker"><span>01 / GET TO KNOW US</span><i></i></div>
            <div class="welcome-copy">
                <h2>{{ $settings['about_title'] ?: 'A little more care in every smile.' }}</h2>
                <p>{{ \Illuminate\Support\Str::limit($settings['about_text'], 330) }}</p>
                <a class="text-link" href="{{ route('about') }}">More about our clinic <span aria-hidden="true">→</span></a>
            </div>
            <div class="welcome-note">
                <span class="note-symbol" aria-hidden="true">M<span>+</span></span>
                <p>Dental care should feel clear, considered, and centered around you.</p>
                <a href="{{ route('vision') }}">Read our vision <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    @if($services->isNotEmpty())
        <section class="section-pad section-tint">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">PERSONALIZED DENTAL CARE</span><h2>Care for every kind of smile.</h2></div>
                    <a class="text-link" href="{{ route('services') }}">All services <span aria-hidden="true">→</span></a>
                </div>
                <div class="card-grid card-grid-4">
                    @foreach($services as $item)
                        @include('site.partials.content-card', ['item' => $item, 'cardType' => 'service'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($treatments->isNotEmpty())
        <section class="section-pad section-tint">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">TREATMENT OPTIONS</span><h2>Explore care for your smile.</h2></div>
                    <a class="text-link" href="{{ route('treatments') }}">All treatments <span aria-hidden="true">→</span></a>
                </div>
                <div class="card-grid card-grid-3">
                    @foreach($treatments as $item)
                        @include('site.partials.content-card', ['item' => $item, 'cardType' => 'treatment'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($staff->isNotEmpty())
        <section class="section-pad">
            <div class="container team-preview">
                <div class="team-intro">
                    <span class="eyebrow">PEOPLE MAKE THE DIFFERENCE</span>
                    <h2>Meet the people behind your care.</h2>
                    <p>Get to know our doctors and team before you visit. We believe good care begins with listening.</p>
                    <a class="button button-outline" href="{{ route('team') }}">Meet our team <span aria-hidden="true">↗</span></a>
                </div>
                <div class="team-cards">
                    @foreach($staff as $item)
                        @include('site.partials.content-card', ['item' => $item, 'cardType' => 'staff'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($facilities->isNotEmpty())
        <section class="section-pad section-dark">
            <div class="container">
                <div class="section-heading section-heading-light">
                    <div><span class="eyebrow">THOUGHTFUL SPACES</span><h2>Designed around your comfort.</h2></div>
                    <a class="text-link text-link-light" href="{{ route('facilities') }}">Explore our facilities <span aria-hidden="true">→</span></a>
                </div>
                <div class="card-grid card-grid-3">
                    @foreach($facilities as $item)
                        @include('site.partials.content-card', ['item' => $item, 'cardType' => 'facility'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($testimonials->isNotEmpty())
        <section class="section-pad testimonial-section">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">KIND WORDS, SHARED WITH PERMISSION</span><h2>Experiences from our patients.</h2></div>
                    <a class="text-link" href="{{ route('testimonials') }}">Read all testimonials <span aria-hidden="true">→</span></a>
                </div>
                <div class="card-grid card-grid-3">
                    @foreach($testimonials as $item)
                        @include('site.partials.content-card', ['item' => $item, 'cardType' => 'testimonial'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($gallery->isNotEmpty())
        <section class="section-pad section-tint">
            <div class="container">
                <div class="section-heading">
                    <div><span class="eyebrow">A LOOK AROUND</span><h2>A space to feel at ease.</h2></div>
                    <a class="text-link" href="{{ route('gallery') }}">Visit the gallery <span aria-hidden="true">→</span></a>
                </div>
                <div class="gallery-preview">
                    @foreach($gallery as $item)
                        <a class="gallery-thumb" href="{{ route('gallery') }}" aria-label="{{ $item->title }}">
                            <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}">
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="closing-cta">
        <div class="container closing-inner">
            <div><span class="eyebrow">WHEN YOU'RE READY</span><h2>Let's take the next step, together.</h2><p>Tell us what works for you. Our team will be in touch about your appointment request.</p></div>
            <a class="button button-light" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
