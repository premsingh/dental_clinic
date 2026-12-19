<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function create()
    {
        return view('site.booking', [
            'settings' => app(SiteController::class)->bookingSettings(),
            'services' => \App\Models\ContentItem::published()->where('type', 'service')->get(),
            'doctors' => \App\Models\ContentItem::published()->where('type', 'staff')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:120'],
            'patient_phone' => ['required', 'string', 'max:40'],
            'patient_email' => ['nullable', 'email', 'max:255'],
            'service_id' => ['nullable', Rule::exists('content_items', 'id')->where(fn ($query) => $query->where('type', 'service')->where('is_published', true))],
            'doctor_id' => ['nullable', Rule::exists('content_items', 'id')->where(fn ($query) => $query->where('type', 'staff')->where('is_published', true))],
            'preferred_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Appointment::create($data);

        return redirect()->route('booking.create')->with('success', 'Your appointment request has been received. Our team will contact you to confirm it.');
    }
}
