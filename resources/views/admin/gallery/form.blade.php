@extends('admin.layout')

@section('title', $item->exists ? 'Edit gallery image' : 'Add gallery image')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">PUBLIC WEBSITE / GALLERY</span><h1>{{ $item->exists ? 'Edit gallery image' : 'Add gallery image' }}</h1><p>Images are published to the public gallery when saved.</p></div>
        <a class="button button-outline" href="{{ route('admin.gallery.index') }}">← Gallery</a>
    </div>
    <form class="admin-panel admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}">
        @csrf
        @if($item->exists)@method('PUT')@endif
        <div class="admin-field">
            <label for="title">Image title</label>
            <input id="title" name="title" value="{{ old('title', $item->title) }}" required maxlength="160">
        </div>
        <div class="admin-field">
            <label for="sort_order">Display order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $item->sort_order ?? 0) }}" required>
        </div>
        <div class="admin-field">
            <label for="image">Image <span class="optional">(JPG, PNG, GIF or WebP; up to 4 MB)@if($item->exists) — leave blank to keep the current image @endif</span></label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp" @unless($item->exists)required @endunless>
            @if($item->image_path)
                <img class="admin-image-preview" src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}">
            @endif
        </div>
        <div class="admin-field">
            <label for="description">Short description <span class="optional">(optional)</span></label>
            <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description', $item->description) }}</textarea>
        </div>
        <div class="admin-form-actions">
            <button class="button" type="submit">{{ $item->exists ? 'Save changes' : 'Add image' }} <span aria-hidden="true">↗</span></button>
        </div>
    </form>
@endsection
