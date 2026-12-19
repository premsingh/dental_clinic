@extends('admin.layout')

@section('title', 'Website content')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">PUBLIC WEBSITE</span><h1>Website content</h1><p>Manage facilities, services, staff, testimonials, and gallery images.</p></div>
        <a class="button" href="{{ route('admin.content.create') }}">Add content <span aria-hidden="true">+</span></a>
    </div>
    <section class="admin-panel">
        <form class="filter-form" method="GET" action="{{ route('admin.content.index') }}">
            <label for="content-filter">Show</label>
            <select id="content-filter" name="type">
                <option value="">All content types</option>
                @foreach($types as $key => $label)<option value="{{ $key }}" @selected($selectedType === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="button button-outline button-small" type="submit">Filter</button>
        </form>
        @if($items->isNotEmpty())
            <div class="table-wrap"><table class="admin-table"><thead><tr><th>Content</th><th>Type</th><th>Order</th><th>Visibility</th><th>Actions</th></tr></thead><tbody>
                @foreach($items as $item)
                    <tr>
                        <td><strong>{{ $item->title }}</strong>@if($item->category)<small>{{ $item->category }}</small>@elseif($item->subtitle)<small>{{ $item->subtitle }}</small>@endif</td>
                        <td>{{ $types[$item->type] ?? $item->type }}</td>
                        <td>{{ $item->sort_order }}</td>
                        <td><span class="status {{ $item->is_published ? 'status-confirmed' : 'status-pending' }}">{{ $item->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td class="table-actions"><a class="text-link" href="{{ route('admin.content.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.content.destroy', $item) }}" onsubmit="return confirm('Delete this content item?')">@csrf @method('DELETE')<button class="button-link danger-link" type="submit">Delete</button></form></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $items->links() }}</div>
        @else
            <div class="admin-empty">No content has been added yet. Create your first item to publish it on the website.</div>
        @endif
    </section>
@endsection
