@extends('layouts.store')

@section('content')
<section class="checkout-grid">
    <div class="form-card">
        <p class="eyebrow">Checkout Page</p>
        <h2>Billing and shipping</h2>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form class="admin-form" method="POST" action="{{ route('checkout.process') }}">
            @csrf
            <div class="form-grid">
                <div class="form-row">
                    <label class="form-label" for="customer_name">Full Name</label>
                    <input class="form-input" id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" required>
                </div>

                <div class="form-row">
                    <label class="form-label" for="customer_email">Email</label>
                    <input class="form-input" id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" required>
                </div>

                <div class="form-row">
                    <label class="form-label" for="customer_phone">Phone</label>
                    <input class="form-input" id="customer_phone" name="customer_phone" type="text" value="{{ old('customer_phone') }}">
                </div>

                <div class="form-row form-row--full">
                    <label class="form-label" for="shipping_address">Shipping Address</label>
                    <textarea class="form-textarea" id="shipping_address" name="shipping_address" rows="5" required>{{ old('shipping_address') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <a class="form-link" href="{{ route('cart.index') }}">Back to cart</a>
                <button class="button button--primary" type="submit">Pay with Stripe</button>
            </div>
        </form>
    </div>

    <div class="form-card">
        <p class="eyebrow">Order Summary</p>
        <h2>Items</h2>
        <div class="summary-list">
            @foreach ($cartItems as $item)
                <div class="summary-item">
                    <div>
                        <strong>{{ $item['product']->name }}</strong>
                        <span>Qty: {{ $item['quantity'] }}</span>
                    </div>
                    <strong>${{ number_format($item['line_total'], 2) }}</strong>
                </div>
            @endforeach
        </div>
        <div class="checkout-summary checkout-summary--stacked">
            <div>
                <span>Total</span>
                <strong>${{ number_format($cartTotal, 2) }}</strong>
            </div>
        </div>
    </div>
</section>
@endsection
