@extends('site.layout')

@section('title', 'Request an appointment | '.$settings['brand_name'])

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner">
            <span class="eyebrow">YOUR VISIT STARTS HERE</span>
            <h1>Request an appointment.</h1>
            <p>Share your preferred date and time. Our team will contact you to confirm availability.</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container booking-layout">
            <div class="booking-note">
                <span class="eyebrow">A QUICK NOTE</span>
                <h2>We look forward to meeting you.</h2>
                <p>This form sends an appointment request, not a confirmed booking. A member of our team will get in touch to confirm the details.</p>
                @if($settings['phone'])<a class="text-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}">Prefer to call? {{ $settings['phone'] }} <span aria-hidden="true">→</span></a>@endif
            </div>
            <form class="form-card" method="POST" action="{{ route('booking.store') }}">
                @csrf
                <span class="eyebrow">APPOINTMENT REQUEST</span>
                <h2>Tell us what works for you.</h2>
                <div class="form-row">
                    <div><label for="patient-name">Your name</label><input id="patient-name" name="patient_name" value="{{ old('patient_name') }}" autocomplete="name" required></div>
                    <div><label for="patient-phone">Phone number</label><input id="patient-phone" name="patient_phone" value="{{ old('patient_phone') }}" type="tel" autocomplete="tel" required></div>
                </div>
                <label for="patient-email">Email address <span class="optional">(optional)</span></label>
                <input id="patient-email" name="patient_email" type="email" value="{{ old('patient_email') }}" autocomplete="email">
                <div class="form-row">
                    <div>
                        <label for="service-id">Service <span class="optional">(optional)</span></label>
                        <select id="service-id" name="service_id">
                            <option value="">Not sure yet</option>
                            @foreach($services as $service)<option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label for="doctor-id">Preferred doctor <span class="optional">(optional)</span></label>
                        <select id="doctor-id" name="doctor_id">
                            <option value="">No preference</option>
                            @foreach($doctors as $doctor)<option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>{{ $doctor->title }}{{ $doctor->subtitle ? ' — '.$doctor->subtitle : '' }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div><label for="preferred-date">Preferred date</label><input id="preferred-date" name="preferred_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}" required></div>
                    <div><label for="preferred-time">Preferred time</label><input id="preferred-time" name="preferred_time" type="time" value="{{ old('preferred_time') }}" required></div>
                </div>
                <label for="booking-message">Anything you'd like us to know? <span class="optional">(optional)</span></label>
                <textarea id="booking-message" name="message" rows="4">{{ old('message') }}</textarea>
                <button class="button" type="submit">Send appointment request <span aria-hidden="true">↗</span></button>
                <p class="form-footnote">Your details are used only to respond to this request.</p>
            </form>
        </div>
    </section>
@endsection
