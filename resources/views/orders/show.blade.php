@extends('layouts.app')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Order Details</p>
            <h2>{{ $order->order_number ?? 'Order' }}</h2>
            <p class="section-copy">Customer, payment, shipping, and item details in one place.</p>
        </div>

        <div class="table-actions">
            <a class="button button--ghost" href="{{ route('orders.index') }}">Back</a>
            <a class="button button--primary" href="{{ route('orders.edit', $order) }}">Edit Order</a>
        </div>
    </div>

    <div class="detail-grid">
        <article class="detail-card">
            <p class="eyebrow">Customer</p>
            <h3>{{ $order->customer_name }}</h3>
            <div class="detail-list">
                <div><strong>Email:</strong> {{ $order->customer_email }}</div>
                <div><strong>Phone:</strong> {{ $order->customer_phone ?: 'N/A' }}</div>
                <div><strong>Shipping:</strong> {{ $order->shipping_address ?: 'N/A' }}</div>
            </div>
        </article>

        <article class="detail-card">
            <p class="eyebrow">Order Meta</p>
            <h3>Summary</h3>
            <div class="detail-list">
                <div><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
                <div><strong>Payment:</strong> {{ ucfirst($order->payment_status ?? 'pending') }}</div>
                <div><strong>Ordered At:</strong> {{ $order->ordered_at?->format('d M Y h:i A') }}</div>
                <div><strong>Total:</strong> ${{ number_format((float) $order->total_price, 2) }}</div>
            </div>
        </article>
    </div>

    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product?->name ?? 'Product' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                        <td>${{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
