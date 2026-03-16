@extends('layouts.store')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Cart Page</p>
            <h2>Your Cart</h2>
            <p class="section-copy">Review items before moving to checkout.</p>
        </div>
        <a class="button button--ghost" href="{{ route('store.home') }}">Continue Shopping</a>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @if ($cartItems->isEmpty())
        <div class="empty-state">
            <h3>Your cart is empty.</h3>
            <a class="button button--primary" href="{{ route('store.home') }}">Browse Products</a>
        </div>
    @else
        <div class="table-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
                        <tr>
                            <td>{{ $item['product']->name }}</td>
                            <td>${{ number_format($item['unit_price'], 2) }}</td>
                            <td>
                                <form class="cart-update-form" method="POST" action="{{ route('cart.update', $item['product']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input class="form-input form-input--small" name="quantity" type="number" min="1" max="{{ $item['product']->stock }}" value="{{ $item['quantity'] }}">
                                    <button class="button button--ghost" type="submit">Update</button>
                                </form>
                            </td>
                            <td>${{ number_format($item['line_total'], 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button--ghost" type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="checkout-summary">
            <div>
                <span>Subtotal</span>
                <strong>${{ number_format($cartTotal, 2) }}</strong>
            </div>
            <a class="button button--primary" href="{{ route('checkout.index') }}">Proceed to Checkout</a>
        </div>
    @endif
</section>
@endsection
