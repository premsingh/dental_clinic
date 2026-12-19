<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign in | M Dental clinic</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">M<span>+</span></span>
            <span class="brand-name">M Dental clinic<small>ADMINISTRATION</small></span>
        </a>
        <span class="eyebrow">SECURE AREA</span>
        <h1>Welcome back.</h1>
        <p>Sign in with your administrator account to manage the website.</p>
        @if($errors->any())<div class="notice notice-error" role="alert">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('admin.login.store') }}" class="login-form">
            @csrf
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="button" type="submit">Sign in <span aria-hidden="true">↗</span></button>
        </form>
        <a class="back-link" href="{{ route('home') }}">← Back to the website</a>
    </main>
</body>
</html>
