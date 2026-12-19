@extends('admin.layout')

@section('title', $groupTitle)

@section('content')
    <div class="admin-page-heading">
        <div><span class="eyebrow">WEBSITE SETTINGS</span><h1>{{ $groupTitle }}</h1><p>These details appear on the public-facing website.</p></div>
    </div>
    <form class="admin-panel admin-form" method="POST" action="{{ route('admin.settings.update', $group) }}">
        @csrf
        @method('PUT')
        @foreach($fields as $key => $field)
            <div class="admin-field">
                <label for="{{ $key }}">{{ $field['label'] }}</label>
                @if($field['type'] === 'textarea')
                    <textarea id="{{ $key }}" name="settings[{{ $key }}]" rows="5">{{ old('settings.'.$key, $values[$key] ?? '') }}</textarea>
                @else
                    <input id="{{ $key }}" name="settings[{{ $key }}]" type="{{ $field['type'] }}" value="{{ old('settings.'.$key, $values[$key] ?? '') }}">
                @endif
                @if($key === 'map_embed_url')<small>Paste a Google Maps embed URL (not the general directions URL). Leave blank to embed a map based on the clinic address.</small>@endif
            </div>
        @endforeach
        <div class="admin-form-actions"><button class="button" type="submit">Save changes <span aria-hidden="true">↗</span></button></div>
    </form>
@endsection
