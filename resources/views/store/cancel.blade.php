@extends('layouts.store')

@section('content')
<section class="completion-card">
    <p class="eyebrow">Payment Cancelled</p>
    <h1>Checkout was not completed</h1>
    <p>Your cart is still available. You can review it and try again.</p>

    <div class="form-actions">
        <a class="button button--ghost" href="{{ route('cart.index') }}">Back to Cart</a>
        <a class="button button--primary" href="{{ route('checkout.index') }}">Retry Checkout</a>
    </div>
</section>
@endsection
