@extends('admin.layout')

@section('title', $item->exists ? 'Edit content' : 'Add content')

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">PUBLIC WEBSITE</span><h1>{{ $item->exists ? 'Edit content' : 'Add content' }}</h1><p>Unpublished items are visible only to administrators.</p></div>
        <a class="button button-outline" href="{{ route('admin.content.index') }}">← All content</a>
    </div>
    <form class="admin-panel admin-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.content.update', $item) : route('admin.content.store') }}">
        @csrf
        @if($item->exists)@method('PUT')@endif
        <div class="admin-field">
            <label for="type">Content type</label>
            <select id="type" name="type" required>
                @foreach($types as $key => $label)<option value="{{ $key }}" @selected(old('type', $item->type) === $key)>{{ $label }}</option>@endforeach
            </select>
        </div>
        <div class="admin-field"><label for="title">Name / heading</label><input id="title" name="title" value="{{ old('title', $item->title) }}" required maxlength="160"></div>
        <div class="admin-field">
            <label for="category">{{ old('type', $item->type) === 'treatment' ? 'Treatment category' : (old('type', $item->type) === 'service' ? 'Service category' : 'Category (optional)') }}</label>
            <input id="category" name="category" value="{{ old('category', $item->category) }}" maxlength="100">
            @if(in_array(old('type', $item->type), ['treatment', 'service'], true))<small>Group similar items together, for example preventive care, care for specific needs, or coordinated care.</small>@endif
        </div>
        <div class="admin-field"><label for="subtitle">Specialty / short label <span class="optional">(optional)</span></label><input id="subtitle" name="subtitle" value="{{ old('subtitle', $item->subtitle) }}" maxlength="180"></div>
        <div class="admin-field"><label for="description">Description / testimonial text</label><textarea id="description" name="description" rows="6">{{ old('description', $item->description) }}</textarea></div>
        <div class="admin-field">
            <label for="service_ids">Services offered by this staff member <span class="optional">(for doctor/staff profiles)</span></label>
            @php($selectedServices = old('service_ids', $item->exists ? $item->services->pluck('id')->all() : []))
            <select id="service_ids" name="service_ids[]" multiple size="4">
                @foreach($services as $service)<option value="{{ $service->id }}" @selected(in_array($service->id, $selectedServices))>{{ $service->title }}</option>@endforeach
            </select>
            <small>Hold Ctrl (Windows) or Command (Mac) to select more than one service.</small>
        </div>
        <div class="admin-field">
            <label for="image">Image <span class="optional">(JPG, PNG, GIF or WebP; up to 4 MB)</span></label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp">
            @if($item->image_path)<img class="admin-image-preview" src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}">@endif
        </div>
        <div class="admin-field"><label for="image_alt">Image alternative text</label><input id="image_alt" name="image_alt" value="{{ old('image_alt', $item->image_alt) }}" maxlength="255"></div>
        <div class="form-row">
            <div class="admin-field"><label for="rating">Rating <span class="optional">(optional, 1–5)</span></label><input id="rating" name="rating" type="number" min="1" max="5" value="{{ old('rating', $item->rating) }}"></div>
            <div class="admin-field"><label for="sort_order">Display order</label><input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $item->sort_order ?? 0) }}" required></div>
        </div>
        <label class="checkbox-label"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))> Feature this item on the homepage (where supported)</label>
        <label class="checkbox-label"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Publish this item</label>
        <div class="admin-form-actions"><button class="button" type="submit">{{ $item->exists ? 'Save changes' : 'Create content' }} <span aria-hidden="true">↗</span></button></div>
    </form>
@endsection
