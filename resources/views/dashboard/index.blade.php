@extends('layouts.app')

@section('content')
<section class="hero-card">
    <div>
        <p class="eyebrow">Dashboard Overview</p>
        <h2>Welcome back, {{ auth()->user()->name }}.</h2>
        <p class="hero-card__copy">Your admin area is now connected to Breeze authentication with a cleaner layout, proper navigation, and consistent styling.</p>
    </div>

    <div class="hero-card__badge">
        <span>Logged in as</span>
        <strong>{{ auth()->user()->email }}</strong>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Total Products</span>
        <strong>{{ $productCount }}</strong>
        <small>{{ $activeProductCount }} active in catalog</small>
    </article>
    <article class="stat-card">
        <span>Total Orders</span>
        <strong>{{ $orderCount }}</strong>
        <small>All recorded orders</small>
    </article>
    <article class="stat-card">
        <span>Pending Orders</span>
        <strong>{{ $pendingOrderCount }}</strong>
        <small>Need processing</small>
    </article>
    <article class="stat-card">
        <span>Quick Access</span>
        <strong>{{ $activeProductCount > 0 ? 'Live' : 'Setup' }}</strong>
        <small>Catalog and orders are ready</small>
    </article>
</section>

<section class="content-grid">
    <article class="panel-card">
        <div class="panel-card__header">
            <div>
                <p class="eyebrow">Products</p>
                <h3>Recent products</h3>
            </div>
            <a class="panel-link" href="{{ route('products.index') }}">Manage products</a>
        </div>

        <div class="activity-list">
            @forelse ($recentProducts as $product)
                <div class="activity-item">
                    <strong>{{ $product->name }}</strong>
                    <span>SKU: {{ $product->sku }} | Price: ${{ number_format((float) $product->price, 2) }} | Stock: {{ $product->stock }}</span>
                </div>
            @empty
                <div class="activity-item">
                    <strong>No products yet</strong>
                    <span>Create your first product to start receiving orders.</span>
                </div>
            @endforelse
        </div>
    </article>

    <article class="panel-card">
        <div class="panel-card__header">
            <div>
                <p class="eyebrow">Orders</p>
                <h3>Recent orders</h3>
            </div>
            <a class="panel-link" href="{{ route('orders.index') }}">Manage orders</a>
        </div>

        <div class="action-grid">
            @forelse ($recentOrders as $order)
                <a class="action-card" href="{{ route('orders.edit', $order) }}">
                    <strong>{{ $order->customer_name }} | {{ ucfirst($order->status) }}</strong>
                    <span>{{ $order->items->count() }} item(s) | Qty: {{ $order->quantity }} | Total: ${{ number_format((float) $order->total_price, 2) }}</span>
                </a>
            @empty
                <a class="action-card" href="{{ route('orders.create') }}">
                    <strong>No orders yet</strong>
                    <span>Create your first order from the order management screen.</span>
                </a>
            @endforelse
        </div>
    </article>
</section>
@endsection
