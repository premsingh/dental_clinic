@extends('admin.layout')

@section('title', 'Contact messages')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">INBOX</span><h1>Contact messages</h1><p>Messages submitted through the public contact form.</p></div>
    </div>
    <section class="admin-panel">
        @if($messages->isNotEmpty())
            <div class="table-wrap"><table class="admin-table"><thead><tr><th>From</th><th>Subject</th><th>Received</th><th>State</th><th></th></tr></thead><tbody>
                @foreach($messages as $message)
                    <tr>
                        <td><a href="{{ route('admin.messages.show', $message) }}"><strong>{{ $message->name }}</strong></a><small>{{ $message->email }}</small></td>
                        <td>{{ $message->subject ?: 'General enquiry' }}</td>
                        <td>{{ $message->created_at->format('M j, Y, g:i A') }}</td>
                        <td><span class="status {{ $message->is_read ? 'status-confirmed' : 'status-pending' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span></td>
                        <td><a class="text-link" href="{{ route('admin.messages.show', $message) }}">Open →</a></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $messages->links() }}</div>
        @else
            <div class="admin-empty">Your inbox is empty. New public enquiries will appear here.</div>
        @endif
    </section>
@endsection
