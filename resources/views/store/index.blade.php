@extends('layouts.store')

@section('content')
@php($cartCount = collect(session('cart', []))->sum('quantity'))

<div class="store-hero">
    <div>
        <p class="eyebrow">Modern Store</p>
        <h1>Premium tech products with a full Laravel cart and checkout flow.Testtest</h1>
        <p>Browse products, open a single product page, add items to cart, checkout with Stripe, and land on an order completion page.</p>
    </div>

    <div class="store-hero__panel">
        <span>Cart Items</span>
        <strong>{{ $cartCount }}</strong>
        <a class="button button--primary" href="{{ route('cart.index') }}">Open Cart</a>
    </div>
</div>

<section class="featured-strip">
    @foreach ($featuredProducts as $product)
        <article class="featured-card">
            <p class="eyebrow">Featured</p>
            <h3>{{ $product->name }}</h3>
            <span>${{ number_format((float) $product->price, 2) }}</span>
        </article>
    @endforeach
</section>

<section class="catalog-grid">
    @foreach ($products as $product)
        <article class="catalog-card">
            <div class="catalog-card__visual">
                <span>{{ substr($product->name, 0, 1) }}</span>
            </div>
            <div class="catalog-card__body">
                <h3>{{ $product->name }}</h3>
                <p>{{ $product->description }}</p>
                <div class="catalog-card__meta">
                    <strong>${{ number_format((float) $product->price, 2) }}</strong>
                    <small>Stock: {{ $product->stock }}</small>
                </div>
                <div class="catalog-card__actions">
                    <a class="button button--ghost" href="{{ route('store.products.show', $product) }}">View Product</a>
                    <form method="POST" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="button button--primary" type="submit">Add to Cart</button>
                    </form>
                </div>
            </div>
        </article>
    @endforeach
</section>

<div class="pagination-wrap">
    {{ $products->links() }}
</div>
@endsection
