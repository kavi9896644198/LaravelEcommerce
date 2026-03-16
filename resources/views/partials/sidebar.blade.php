<aside class="sidebar">
    <div class="sidebar__section">
        <p class="sidebar__title">Main Menu</p>

        <nav class="sidebar__nav">
            <a class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                Overview
            </a>
            <a class="{{ request()->routeIs('products.*') ? 'is-active' : '' }}" href="{{ route('products.index') }}">
                Products
            </a>
            <a class="{{ request()->routeIs('orders.*') ? 'is-active' : '' }}" href="{{ route('orders.index') }}">
                Orders
            </a>
            <a class="{{ request()->routeIs('profile.*') ? 'is-active' : '' }}" href="{{ route('profile.edit') }}">
                Profile Settings
            </a>
            <a href="{{ url('/') }}">
                Website Home
            </a>
        </nav>
    </div>

    <div class="sidebar__section sidebar__section--highlight">
        <p class="sidebar__title">Today's Focus</p>
        <strong>Catalog and sales</strong>
        <span>You can now manage product records and create or update customer orders from the admin panel.</span>
    </div>
</aside>
