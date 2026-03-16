@extends('layouts.app')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Order Management</p>
            <h2>Update Order</h2>
            <p class="section-copy">Edit product selection, quantity, and order status.</p>
        </div>
    </div>

    <div class="form-card">
        <form class="admin-form" method="POST" action="{{ route('orders.update', $order) }}">
            @csrf
            @method('PUT')
            @include('orders.partials.form', ['order' => $order])
            <div class="form-actions">
                <a class="form-link" href="{{ route('orders.index') }}">Back to orders</a>
                <button class="button button--primary" type="submit">Update Order</button>
            </div>
        </form>
    </div>
</section>
@endsection
