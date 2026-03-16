@extends('layouts.app')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Product Management</p>
            <h2>Update Product</h2>
            <p class="section-copy">Edit product information, stock, and active state.</p>
        </div>
    </div>

    <div class="form-card">
        <form class="admin-form" method="POST" action="{{ route('products.update', $product) }}">
            @csrf
            @method('PUT')
            @include('products.partials.form', ['product' => $product])
            <div class="form-actions">
                <a class="form-link" href="{{ route('products.index') }}">Back to products</a>
                <button class="button button--primary" type="submit">Update Product</button>
            </div>
        </form>
    </div>
</section>
@endsection
