@extends('site.layout')

@section('title', 'Contact us | '.$settings['brand_name'])

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner">
            <span class="eyebrow">WE'RE HERE TO HELP</span>
            <h1>Let's get in touch.</h1>
            <p>Questions about visiting us? Send a message or use the details below to reach our team.</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container contact-layout">
            <div class="contact-details">
                <span class="eyebrow">CONTACT DETAILS</span>
                <h2>We'd be happy to hear from you.</h2>
                @if($settings['phone'])<div class="contact-detail"><span>CALL US</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a></div>@endif
                @if($settings['email'])<div class="contact-detail"><span>EMAIL</span><a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></div>@endif
                @if($settings['address'])<div class="contact-detail"><span>VISIT</span><p>{{ $settings['address'] }}</p></div>@endif
                @if($settings['opening_hours'])<div class="contact-detail"><span>OPENING HOURS</span><p>{{ $settings['opening_hours'] }}</p></div>@endif
                <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($settings['address']) }}" target="_blank" rel="noopener noreferrer">Find us on Google Maps <span aria-hidden="true">↗</span></a>
                <div class="map-frame"><iframe src="{{ $settings['map_embed_url'] }}" title="Map showing the location of M Dental clinic" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
            </div>
            <form class="form-card" method="POST" action="{{ route('contact.store') }}">
                @csrf
                <span class="eyebrow">SEND A MESSAGE</span>
                <h2>How can we help?</h2>
                <label for="contact-name">Your name</label>
                <input id="contact-name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                <label for="contact-email">Email address</label>
                <input id="contact-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                <label for="contact-mobile-number">Mobile number <span class="optional">(optional)</span></label>
                <input id="contact-mobile-number" type="tel" name="mobile_number" value="{{ old('mobile_number') }}" autocomplete="tel" maxlength="40">
                <label for="contact-subject">Subject <span class="optional">(optional)</span></label>
                <input id="contact-subject" name="subject" value="{{ old('subject') }}">
                <label for="contact-message">Your message</label>
                <textarea id="contact-message" name="message" rows="5" required>{{ old('message') }}</textarea>
                <button class="button" type="submit">Send message <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </section>
@endsection
