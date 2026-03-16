@extends('layouts.app')

@section('content')
<section class="page-section">
    <div class="section-header">
        <div>
            <p class="eyebrow">Order Management</p>
            <h2>Orders</h2>
            <p class="section-copy">Track customer orders and update their status.</p>
        </div>

        <a class="button button--primary" href="{{ route('orders.create') }}">Create Order</a>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Items</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Ordered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->order_number ?? 'N/A' }}</td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong><br>
                            <span>{{ $order->customer_email }}</span>
                        </td>
                        <td>{{ $order->product?->name ?? '-' }}</td>
                        <td>{{ $order->items->count() }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>${{ number_format((float) $order->total_price, 2) }}</td>
                        <td>
                            <span class="status-pill status-pill--{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ ucfirst($order->payment_status ?? 'pending') }}</td>
                        <td>{{ $order->ordered_at?->format('d M Y') }}</td>
                        <td class="table-actions">
                            <a class="table-link" href="{{ route('orders.show', $order) }}">View</a>
                            <a class="table-link" href="{{ route('orders.edit', $order) }}">Edit</a>
                            <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order?');">
                                @csrf
                                @method('DELETE')
                                <button class="table-button" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $orders->links() }}
    </div>
</section>
@endsection
