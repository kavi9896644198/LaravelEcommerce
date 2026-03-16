@extends('layouts.store')

@section('content')
<section class="product-detail">
    <div class="product-detail__visual">
        <span>{{ substr($product->name, 0, 1) }}</span>
    </div>

    <div class="product-detail__content">
        <p class="eyebrow">Single Product Page</p>
        <h1>{{ $product->name }}</h1>
        <p class="product-copy">{{ $product->description }}</p>
        <div class="product-meta">
            <strong>${{ number_format((float) $product->price, 2) }}</strong>
            <span>SKU: {{ $product->sku }}</span>
            <span>Available stock: {{ $product->stock }}</span>
        </div>

        <form class="single-product-form" method="POST" action="{{ route('cart.store', $product) }}">
            @csrf
            <div class="form-row">
                <label class="form-label" for="quantity">Quantity</label>
                <input class="form-input" id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1" required>
            </div>
            <div class="form-actions">
                <a class="form-link" href="{{ route('store.home') }}">Back to shop</a>
                <button class="button button--primary" type="submit">Add to Cart</button>
            </div>
        </form>
    </div>
</section>

<section class="related-grid">
    @foreach ($relatedProducts as $relatedProduct)
        <article class="related-card">
            <h3>{{ $relatedProduct->name }}</h3>
            <p>${{ number_format((float) $relatedProduct->price, 2) }}</p>
            <a class="table-link" href="{{ route('store.products.show', $relatedProduct) }}">View</a>
        </article>
    @endforeach
</section>
@endsection
