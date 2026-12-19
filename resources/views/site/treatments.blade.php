@extends('site.layout')

@section('title', $title.' | '.$settings['brand_name'])

@section('content')
    <section class="page-hero treatment-page-hero">
        <div class="container page-hero-inner">
            <span class="eyebrow">TREATMENT OPTIONS</span>
            <h1>{{ $title }}</h1>
            <p>{{ $intro }}</p>
        </div>
    </section>
    <section class="treatment-guidance">
        <div class="container treatment-guidance-inner">
            <span class="guidance-mark" aria-hidden="true">✳</span>
            <p>{{ $note }}</p>
            <a class="text-link" href="{{ route('booking.create') }}">Talk with our team <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    @if($groups->isNotEmpty())
        @foreach($groups as $category => $items)
            <section class="section-pad treatment-category">
                <div class="container">
                    <div class="treatment-category-heading">
                        <span class="eyebrow">EXPLORE BY CATEGORY</span>
                        <h2>{{ $category }}</h2>
                    </div>
                    <div class="card-grid card-grid-3">
                        @foreach($items as $item)
                            @include('site.partials.content-card', ['item' => $item, 'cardType' => 'treatment'])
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
                    <h2>Treatment information is being prepared</h2>
                    <p>Contact our team to discuss your questions and learn about the options available to you.</p>
                    <a class="text-link" href="{{ route('contact') }}">Get in touch <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    @endif
    <section class="closing-cta">
        <div class="container closing-inner">
            <div><span class="eyebrow">PERSONALIZED GUIDANCE</span><h2>Every treatment plan starts with understanding your needs.</h2><p>Request a visit to talk through your concerns and possible next steps.</p></div>
            <a class="button button-light" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
