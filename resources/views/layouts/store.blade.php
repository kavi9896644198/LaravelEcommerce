<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="store-body">
        <div class="store-shell">
            <header class="store-topbar">
                <a class="brand-mark" href="{{ route('store.home') }}">L</a>

                <nav class="store-nav">
                    <a href="{{ route('store.home') }}">Shop</a>
                    <a href="{{ route('cart.index') }}">Cart</a>
                    @auth
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                    @endauth
                </nav>
            </header>

            <main class="store-main">
                @yield('content')
            </main>
        </div>
    </body>
</html>
