@extends('layouts.app')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Order Management</p>
            <h2>Create Order</h2>
            <p class="section-copy">Create a customer order linked to an active product.</p>
        </div>
    </div>

    <div class="form-card">
        <form class="admin-form" method="POST" action="{{ route('orders.store') }}">
            @csrf
            @include('orders.partials.form', ['order' => null])
            <div class="form-actions">
                <a class="form-link" href="{{ route('orders.index') }}">Back to orders</a>
                <button class="button button--primary" type="submit">Create Order</button>
            </div>
        </form>
    </div>
</section>
@endsection
