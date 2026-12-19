@extends('site.layout')

@section('title', $title.' | '.$settings['brand_name'])

@section('content')
    <section class="page-hero treatment-page-hero">
        <div class="container page-hero-inner">
            <span class="eyebrow">CARE AT M DENTAL CLINIC</span>
            <h1>{{ $title }}</h1>
            <p>{{ $intro }}</p>
        </div>
    </section>
    <section class="treatment-guidance">
        <div class="container treatment-guidance-inner">
            <span class="guidance-mark" aria-hidden="true">✳</span>
            <p>{{ $note }}</p>
            <a class="text-link" href="{{ route('booking.create') }}">Request a visit <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    @if($groups->isNotEmpty())
        @foreach($groups as $category => $items)
            <section class="section-pad treatment-category">
                <div class="container">
                    <div class="treatment-category-heading">
                        <span class="eyebrow">CARE FOR YOUR NEEDS</span>
                        <h2>{{ $category }}</h2>
                    </div>
                    <div class="card-grid card-grid-3">
                        @foreach($items as $item)
                            @include('site.partials.content-card', ['item' => $item, 'cardType' => 'service'])
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach
    @else
        <section class="section-pad">
            <div class="container">
                <div class="empty-state">
                    <span class="note-symbol" aria-hidden="true">M<span>+</span></span>
                    <h2>Service information is being prepared</h2>
                    <p>Contact our team to discuss your questions and learn about the care options available to you.</p>
                    <a class="text-link" href="{{ route('contact') }}">Get in touch <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    @endif
    <section class="closing-cta">
        <div class="container closing-inner">
            <div><span class="eyebrow">PERSONALIZED CARE</span><h2>Not sure where to start?</h2><p>Tell us what you need and our team can help you plan a visit.</p></div>
            <a class="button button-light" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
