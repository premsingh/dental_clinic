<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | M Dental clinic</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="admin-body">
    <header class="admin-topbar">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark" aria-hidden="true">M<span>+</span></span>
            <span class="brand-name">M Dental clinic<small>ADMINISTRATION</small></span>
        </a>
        <div class="admin-user">
            <span>{{ auth()->user()->name }}</span>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">View website ↗</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="button button-outline button-small" type="submit">Sign out</button></form>
        </div>
    </header>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <span class="admin-nav-label">WORKSPACE</span>
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Overview</a>
            <a class="{{ request()->routeIs('admin.content.*') ? 'active' : '' }}" href="{{ route('admin.content.index') }}">Website content</a>
            <a class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}">Gallery</a>
            <a class="{{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}">Appointments</a>
            <a class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">Contact messages</a>
            <span class="admin-nav-label admin-nav-spaced">SITE SETTINGS</span>
            <a href="{{ route('admin.settings.edit', 'homepage') }}">Homepage</a>
            <a href="{{ route('admin.settings.edit', 'pages') }}">About & vision</a>
            <a href="{{ route('admin.settings.edit', 'treatments') }}">Treatments page</a>
            <a href="{{ route('admin.settings.edit', 'services') }}">Services page</a>
            <a href="{{ route('admin.settings.edit', 'contact') }}">Contact & location</a>
        </aside>
        <main class="admin-main">
            @if(session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="notice notice-error"><strong>Please check the form and try again.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
