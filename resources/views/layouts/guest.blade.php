<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-body">
        <div class="auth-shell">
            <section class="auth-shell__panel auth-shell__panel--brand">
                <a class="brand-mark" href="{{ url('/') }}">L</a>
                <p class="eyebrow">Breeze Auth</p>
                <h1>Modern admin panel with a cleaner login and dashboard flow.</h1>
                <p class="auth-copy">Sign in or create an account to continue straight to your dashboard.</p>

                <div class="auth-highlights">
                    <div>
                        <strong>Fast access</strong>
                        <span>Login and registration both redirect to the dashboard route.</span>
                    </div>
                    <div>
                        <strong>Single design language</strong>
                        <span>Auth pages and admin layout now use the same visual system.</span>
                    </div>
                </div>
            </section>

            <section class="auth-shell__panel auth-shell__panel--form">
                <div class="auth-card">
                    {{ $slot }}
                </div>
            </section>
        </div>
    </body>
</html>
