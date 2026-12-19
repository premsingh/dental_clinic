@extends('site.layout')

@section('title', $service->title.' | '.$settings['brand_name'])

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner">
            <a class="text-link treatment-back-link" href="{{ route('services') }}">← All services</a>
            @if($service->category)<span class="eyebrow treatment-detail-category">{{ $service->category }}</span>@endif
            <h1>{{ $service->title }}</h1>
            @if($service->subtitle)<p>{{ $service->subtitle }}</p>@endif
        </div>
    </section>
    <section class="section-pad">
        <div class="container treatment-detail-layout">
            <div class="treatment-detail-image">
                @if($service->image_path)
                    <img src="{{ asset('storage/'.$service->image_path) }}" alt="{{ $service->image_alt ?: $service->title }}">
                @else
                    <div class="content-card-placeholder" aria-hidden="true"><span>M<span>+</span></span></div>
                @endif
            </div>
            <div class="treatment-detail-copy">
                <span class="eyebrow">SERVICE INFORMATION</span>
                <div class="prose-copy">{!! nl2br(e($service->description ?: 'Contact our team to learn more about this service and whether it may be suitable for you.')) !!}</div>
                <p class="treatment-disclaimer">Recommendations depend on individual needs and clinical findings. Your dental professional can discuss suitable options with you.</p>
                <a class="button" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
@endsection
