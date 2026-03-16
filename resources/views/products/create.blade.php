@extends('layouts.app')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Product Management</p>
            <h2>Create Product</h2>
            <p class="section-copy">Add a new product with pricing and stock details.</p>
        </div>
    </div>

    <div class="form-card">
        <form class="admin-form" method="POST" action="{{ route('products.store') }}">
            @csrf
            @include('products.partials.form', ['product' => null])
            <div class="form-actions">
                <a class="form-link" href="{{ route('products.index') }}">Back to products</a>
                <button class="button button--primary" type="submit">Create Product</button>
            </div>
        </form>
    </div>
</section>
@endsection
