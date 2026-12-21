@extends('admin.layout')

@section('title', 'Gallery')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">PUBLIC WEBSITE</span><h1>Gallery</h1><p>Manage the images shown on your public gallery page.</p></div>
        <a class="button" href="{{ route('admin.gallery.create') }}">Add image <span aria-hidden="true">+</span></a>
    </div>
    <section class="admin-panel">
        @if($items->isNotEmpty())
            <div class="table-wrap"><table class="admin-table"><thead><tr><th>Image</th><th>Image title</th><th>Short description</th><th>Display order</th><th>Actions</th></tr></thead><tbody>
                @foreach($items as $item)
                    <tr>
                        <td><img class="admin-image-preview" width="100" height="68" src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy"></td>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td>{{ $item->description ?: '—' }}</td>
                        <td>{{ $item->sort_order }}</td>
                        <td class="table-actions">
                            <a class="text-link" href="{{ route('admin.gallery.edit', $item) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete this gallery image?')">
                                @csrf
                                @method('DELETE')
                                <button class="button-link danger-link" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $items->links() }}</div>
        @else
            <div class="admin-empty">No gallery images yet. Add an image to show it on the public gallery page.</div>
        @endif
    </section>
@endsection
