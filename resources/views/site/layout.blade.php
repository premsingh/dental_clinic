<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $settings['tagline'] ?? 'Thoughtful dental care at M Dental clinic.' }}">
    <title>@yield('title', $settings['brand_name'] ?? 'M Dental clinic')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
</head>
<body>
    <div class="topline">
        <div class="container topline-inner">
            <span>{{ $settings['tagline'] ?? 'Thoughtful dental care, centered around you.' }}</span>
            <span>
                @if(!empty($settings['phone']))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a>
                @else
                    Welcome to M Dental clinic
                @endif
            </span>
        </div>
    </div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="M Dental clinic home">
                <span class="brand-mark" aria-hidden="true">M<span>+</span></span>
                <span class="brand-name">{{ $settings['brand_name'] ?? 'M Dental clinic' }}<small>CARE THAT MAKES YOU SMILE</small></span>
            </a>
            <input class="nav-toggle" type="checkbox" id="nav-toggle" aria-label="Toggle navigation">
            <label class="nav-toggle-label" for="nav-toggle"><span></span><span></span><span></span><b>Menu</b></label>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('treatments') }}">Treatments</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('team') }}">Our team</a>
                <a href="{{ route('facilities') }}">Facilities</a>
                <a href="{{ route('gallery') }}">Gallery</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a class="button button-small" href="{{ route('booking.create') }}">Book a visit <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>

    @if(session('success') || $errors->any())
        <div class="container notice-wrap" role="status">
            @if(session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="notice notice-error">
                    <strong>Please check the form and try again.</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-about">
                <a class="brand brand-light" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">M<span>+</span></span>
                    <span class="brand-name">{{ $settings['brand_name'] ?? 'M Dental clinic' }}<small>CARE THAT MAKES YOU SMILE</small></span>
                </a>
                <p>{{ $settings['tagline'] ?? 'Thoughtful dental care, centered around you.' }}</p>
            </div>
            <div>
                <h3>Explore</h3>
                <a href="{{ route('about') }}">About us</a>
                <a href="{{ route('vision') }}">Our vision</a>
                <a href="{{ route('treatments') }}">Treatments</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('team') }}">Doctors & staff</a>
            </div>
            <div>
                <h3>Visit us</h3>
                @if(!empty($settings['address']))<p>{{ $settings['address'] }}</p>@else<p>Contact us for clinic location details.</p>@endif
                @if(!empty($settings['opening_hours']))<p>{{ $settings['opening_hours'] }}</p>@endif
                @if(!empty($settings['phone']))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a>@endif
                @if(!empty($settings['email']))<a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a>@endif
            </div>
            <div class="footer-action">
                <h3>Ready when you are</h3>
                <p>Request a visit and our team will be in touch to confirm.</p>
                <a class="button button-light" href="{{ route('booking.create') }}">Request an appointment <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© {{ date('Y') }} {{ $settings['brand_name'] ?? 'M Dental clinic' }}</span>
            <a href="{{ route('admin.login') }}">Admin</a>
        </div>
    </footer>

    <div class="clinic-chat" data-chat-endpoint="{{ route('chatbot.respond') }}" data-booking-url="{{ route('booking.create') }}">
        <section class="clinic-chat-panel" id="clinic-chat-panel" aria-label="M Dental clinic chat" aria-hidden="true">
            <header class="clinic-chat-header">
                <div>
                    <span class="clinic-chat-status" aria-hidden="true"></span>
                    <strong>M Dental assistant</strong>
                    <small>Clinic information</small>
                </div>
                <button class="clinic-chat-close" type="button" aria-label="Close chat" aria-controls="clinic-chat-panel">×</button>
            </header>
            <div class="clinic-chat-messages" role="log" aria-live="polite">
                <div class="clinic-chat-message clinic-chat-message-bot">
                    Hello! How can I help you today?
                </div>
            </div>
            <form class="clinic-chat-form">
                <label class="sr-only" for="clinic-chat-input">Message M Dental assistant</label>
                <input id="clinic-chat-input" name="message" type="text" maxlength="500" autocomplete="off" placeholder="Ask about appointments..." required>
                <button type="submit" aria-label="Send message">➤</button>
            </form>
        </section>
        <button class="clinic-chat-launcher" type="button" aria-label="Open chat" aria-controls="clinic-chat-panel" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3C7.03 3 3 6.58 3 11c0 2.25 1.05 4.28 2.72 5.72L5 21l4.47-2.24c.82.16 1.67.24 2.53.24 4.97 0 9-3.58 9-8s-4.03-8-9-8Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="8.5" cy="11" r="1" fill="currentColor"/><circle cx="12" cy="11" r="1" fill="currentColor"/><circle cx="15.5" cy="11" r="1" fill="currentColor"/></svg>
            <span>Chat</span>
        </button>
    </div>

    <script>
        (() => {
            const chat = document.querySelector('.clinic-chat');
            const panel = document.querySelector('.clinic-chat-panel');
            const launcher = document.querySelector('.clinic-chat-launcher');
            const closeButton = document.querySelector('.clinic-chat-close');
            const form = document.querySelector('.clinic-chat-form');
            const input = document.querySelector('#clinic-chat-input');
            const messages = document.querySelector('.clinic-chat-messages');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            const setOpen = (open) => {
                panel.classList.toggle('is-open', open);
                panel.setAttribute('aria-hidden', open ? 'false' : 'true');
                launcher.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) input.focus();
            };

            const addMessage = (text, type) => {
                const message = document.createElement('div');
                message.className = `clinic-chat-message clinic-chat-message-${type}`;
                message.textContent = text;
                messages.appendChild(message);
                messages.scrollTop = messages.scrollHeight;
            };

            launcher.addEventListener('click', () => setOpen(!panel.classList.contains('is-open')));
            closeButton.addEventListener('click', () => setOpen(false));

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const message = input.value.trim();
                if (!message) return;

                addMessage(message, 'user');
                input.value = '';
                input.disabled = true;
                form.querySelector('button').disabled = true;

                try {
                    const response = await fetch(chat.dataset.chatEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || ''
                        },
                        body: JSON.stringify({ message })
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Unable to send your message.');
                    addMessage(data.answer, 'bot');
                } catch (error) {
                    addMessage(error.message || 'Please try again in a moment.', 'bot');
                } finally {
                    input.disabled = false;
                    form.querySelector('button').disabled = false;
                    input.focus();
                }
            });
        })();
    </script>
</body>
</html>
