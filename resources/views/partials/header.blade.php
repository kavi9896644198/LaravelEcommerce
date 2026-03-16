<header class="topbar">
    <div>
        <a class="brand-mark" href="{{ route('dashboard') }}">L</a>
        <div class="topbar__brand-copy">
            <p class="eyebrow">Admin Workspace</p>
            <h1>{{ config('app.name', 'Laravel') }} Dashboard</h1>
        </div>
    </div>

    <div class="topbar__actions">
        <a class="topbar__link" href="{{ route('store.home') }}">Store</a>
        <a class="topbar__link" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="topbar__link" href="{{ route('products.index') }}">Products</a>
        <a class="topbar__link" href="{{ route('orders.index') }}">Orders</a>
        @auth
            <a class="topbar__link" href="{{ route('profile.edit') }}">Profile</a>

            <div class="topbar__user">
                <span>{{ auth()->user()->name }}</span>
                <small>{{ auth()->user()->email }}</small>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button button--ghost" type="submit">Logout</button>
            </form>
        @else
            <a class="button button--ghost" href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</header>
