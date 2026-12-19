@extends('admin.layout')

@section('title', 'Appointments')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">PATIENT REQUESTS</span><h1>Appointments</h1><p>Requests are not confirmed until clinic staff contacts the patient.</p></div>
    </div>
    <section class="admin-panel">
        @if($appointments->isNotEmpty())
            <div class="table-wrap"><table class="admin-table"><thead><tr><th>Patient</th><th>Requested visit</th><th>Service / doctor</th><th>Message</th><th>Status</th></tr></thead><tbody>
                @foreach($appointments as $appointment)
                    <tr>
                        <td><strong>{{ $appointment->patient_name }}</strong><small><a href="tel:{{ $appointment->patient_phone }}">{{ $appointment->patient_phone }}</a></small>@if($appointment->patient_email)<small><a href="mailto:{{ $appointment->patient_email }}">{{ $appointment->patient_email }}</a></small>@endif</td>
                        <td>{{ $appointment->preferred_date->format('M j, Y') }}<small>{{ \Illuminate\Support\Carbon::parse($appointment->preferred_time)->format('g:i A') }}</small></td>
                        <td>{{ $appointment->service?->title ?? 'Not specified' }}<small>{{ $appointment->doctor?->title ?? 'No doctor preference' }}</small></td>
                        <td class="message-cell">{{ $appointment->message ?: '—' }}</td>
                        <td><form class="status-form" method="POST" action="{{ route('admin.appointments.update', $appointment) }}">@csrf @method('PATCH')<select name="status" aria-label="Status for {{ $appointment->patient_name }}">@foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $status)<option value="{{ $status }}" @selected($appointment->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="button button-outline button-small" type="submit">Save</button></form></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $appointments->links() }}</div>
        @else
            <div class="admin-empty">No appointment requests have been received.</div>
        @endif
    </section>
@endsection
