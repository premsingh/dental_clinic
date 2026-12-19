@extends('site.layout')

@section('title', $treatment->title.' | '.$settings['brand_name'])

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner">
            <a class="text-link treatment-back-link" href="{{ route('treatments') }}">← All treatments</a>
            @if($treatment->category)<span class="eyebrow treatment-detail-category">{{ $treatment->category }}</span>@endif
            <h1>{{ $treatment->title }}</h1>
            @if($treatment->subtitle)<p>{{ $treatment->subtitle }}</p>@endif
        </div>
    </section>
    <section class="section-pad">
        <div class="container treatment-detail-layout">
            <div class="treatment-detail-image">
                @if($treatment->image_path)
                    <img src="{{ asset('storage/'.$treatment->image_path) }}" alt="{{ $treatment->image_alt ?: $treatment->title }}">
                @else
                    <div class="content-card-placeholder" aria-hidden="true"><span>M<span>+</span></span></div>
                @endif
            </div>
            <div class="treatment-detail-copy">
                <span class="eyebrow">TREATMENT INFORMATION</span>
                <div class="prose-copy">{!! nl2br(e($treatment->description ?: 'Contact our team to learn more about this treatment and whether it may be suitable for you.')) !!}</div>
                <p class="treatment-disclaimer">Treatment suitability and outcomes vary by individual. A dental professional can explain options after assessing your needs.</p>
                <a class="button" href="{{ route('booking.create') }}">Request a consultation <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
@endsection
