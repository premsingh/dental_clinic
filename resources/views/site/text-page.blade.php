@extends('site.layout')

@section('title', $title.' | '.$settings['brand_name'])

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner">
            <span class="eyebrow">M DENTAL CLINIC</span>
            <h1>{{ $title }}</h1>
            <p>{{ $settings['tagline'] }}</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container prose-page">
            <span class="eyebrow">OUR APPROACH</span>
            <div class="prose-copy">{!! nl2br(e($text)) !!}</div>
            <a class="button" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
