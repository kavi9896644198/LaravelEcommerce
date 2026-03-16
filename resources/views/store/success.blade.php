@extends('layouts.store')

@section('content')
<section class="completion-card">
    <p class="eyebrow">Order Completed</p>
    <h1>Payment successful</h1>
    <p>Your order <strong>{{ $order->order_number }}</strong> has been completed.</p>

    <div class="completion-card__meta">
        <div>
            <span>Status</span>
            <strong>{{ ucfirst($order->status) }}</strong>
        </div>
        <div>
            <span>Payment</span>
            <strong>{{ ucfirst($order->payment_status) }}</strong>
        </div>
        <div>
            <span>Total</span>
            <strong>${{ number_format((float) $order->total_price, 2) }}</strong>
        </div>
    </div>

    <div class="summary-list">
        @foreach ($order->items as $item)
            <div class="summary-item">
                <div>
                    <strong>{{ $item->product?->name ?? 'Product' }}</strong>
                    <span>Qty: {{ $item->quantity }}</span>
                </div>
                <strong>${{ number_format((float) $item->line_total, 2) }}</strong>
            </div>
        @endforeach
    </div>

    <div class="form-actions">
        <a class="button button--ghost" href="{{ route('store.home') }}">Continue Shopping</a>
    </div>
</section>
@endsection
