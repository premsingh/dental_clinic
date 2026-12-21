@extends('admin.layout')

@section('title', 'Overview')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">YOUR WEBSITE AT A GLANCE</span><h1>Good day, {{ auth()->user()->name }}.</h1><p>Manage your clinic's website and keep up with patient requests.</p></div>
        <a class="button" href="{{ route('admin.content.create') }}">Add website content <span aria-hidden="true">+</span></a>
    </div>
    <div class="admin-stats">
        <a class="admin-stat" href="{{ route('admin.appointments.index') }}"><span>Pending appointment requests</span><strong>{{ $pendingAppointments }}</strong><small>Review and respond to requests →</small></a>
        <a class="admin-stat" href="{{ route('admin.messages.index') }}"><span>Unread contact messages</span><strong>{{ $unreadMessages }}</strong><small>Open the message inbox →</small></a>
        <a class="admin-stat" href="{{ route('admin.content.index') }}"><span>Published content items</span><strong>{{ $publishedContent }}</strong><small>Manage public content →</small></a>
    </div>
    <section class="admin-panel">
        <div class="admin-panel-heading"><div><h2>Recent appointment requests</h2><p>New requests need confirmation by clinic staff.</p></div><a class="text-link" href="{{ route('admin.appointments.index') }}">View all →</a></div>
        @if($recentAppointments->isNotEmpty())
            <div class="table-wrap"><table class="admin-table"><thead><tr><th>Patient</th><th>Requested date</th><th>Service</th><th>Status</th></tr></thead><tbody>
                @foreach($recentAppointments as $appointment)
                    <tr><td><strong>{{ $appointment->patient_name }}</strong><small>{{ $appointment->patient_phone }}</small></td><td>{{ $appointment->preferred_date->format('M j, Y') }}<small>{{ \Illuminate\Support\Carbon::parse($appointment->preferred_time)->format('g:i A') }}</small></td><td>{{ $appointment->service?->title ?? 'Not specified' }}</td><td><span class="status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td></tr>
                @endforeach
            </tbody></table></div>
        @else
            <div class="admin-empty">No appointment requests yet.</div>
        @endif
    </section>
    <section class="admin-panel quick-links">
        <div class="admin-panel-heading"><div><h2>Quick links</h2><p>Jump directly to a section of your website.</p></div></div>
        <div class="quick-link-grid">
            <a href="{{ route('admin.settings.edit', 'homepage') }}">Edit homepage <span>→</span></a>
            <a href="{{ route('admin.settings.edit', 'pages') }}">Edit About & vision <span>→</span></a>
            <a href="{{ route('admin.settings.edit', 'treatments') }}">Edit treatments page <span>→</span></a>
            <a href="{{ route('admin.settings.edit', 'services') }}">Edit services page <span>→</span></a>
            <a href="{{ route('admin.settings.edit', 'contact') }}">Update contact details <span>→</span></a>
            <a href="{{ route('admin.gallery.index') }}">Manage gallery <span>→</span></a>
            <a href="{{ route('admin.content.index', ['type' => 'service']) }}">Manage services <span>→</span></a>
            <a href="{{ route('admin.content.index', ['type' => 'treatment']) }}">Manage treatments <span>→</span></a>
            <a href="{{ route('admin.content.index', ['type' => 'staff']) }}">Manage doctors & staff <span>→</span></a>
            <a href="{{ route('admin.content.index', ['type' => 'testimonial']) }}">Review testimonials <span>→</span></a>
        </div>
    </section>
@endsection
