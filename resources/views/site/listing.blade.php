@extends('site.layout')

@section('title', $title.' | '.$settings['brand_name'])

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner">
            <span class="eyebrow">M DENTAL CLINIC / {{ strtoupper($type) }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $intro }}</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container">
            @if($items->isNotEmpty())
                <div class="card-grid card-grid-3">
                    @foreach($items as $item)
                        @include('site.partials.content-card', ['item' => $item, 'cardType' => $type === 'testimonial' ? 'testimonial' : $type])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="note-symbol" aria-hidden="true">M<span>+</span></span>
                    <h2>More to come</h2>
                    <p>We are preparing this section. Please contact our team if you would like to know more.</p>
                    <a class="text-link" href="{{ route('contact') }}">Get in touch <span aria-hidden="true">→</span></a>
                </div>
            @endif
        </div>
    </section>
@endsection
