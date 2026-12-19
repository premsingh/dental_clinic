@extends('admin.layout')

@section('title', 'Contact message')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">INBOX / MESSAGE</span><h1>{{ $message->subject ?: 'General enquiry' }}</h1><p>Received {{ $message->created_at->format('F j, Y \a\t g:i A') }}</p></div>
        <a class="button button-outline" href="{{ route('admin.messages.index') }}">← Inbox</a>
    </div>
    <section class="admin-panel message-detail">
        <p><strong>From</strong> {{ $message->name }} · <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
        @if($message->mobile_number)
            <p><strong>Mobile number</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->mobile_number) }}">{{ $message->mobile_number }}</a></p>
        @endif
        <div class="prose-copy">{!! nl2br(e($message->message)) !!}</div>
        <div class="admin-form-actions">
            <a class="button" href="mailto:{{ $message->email }}?subject={{ urlencode('Re: '.($message->subject ?: 'Your enquiry')) }}">Reply by email <span aria-hidden="true">↗</span></a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="button button-danger" type="submit">Delete message</button></form>
        </div>
    </section>
@endsection
