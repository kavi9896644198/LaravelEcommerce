<div class="form-grid">
    <div class="form-row">
        <label class="form-label" for="product_id">Product</label>
        <select class="form-input" id="product_id" name="product_id" required>
            <option value="">Select product</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected((string) old('product_id', $order?->product_id) === (string) $product->id)>
                    {{ $product->name }} ({{ $product->sku }}) - ${{ number_format((float) $product->price, 2) }}
                </option>
            @endforeach
        </select>
        @error('product_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="status">Status</label>
        <select class="form-input" id="status" name="status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $order?->status ?? 'pending') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="customer_name">Customer Name</label>
        <input class="form-input" id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $order?->customer_name) }}" required>
        @error('customer_name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="customer_email">Customer Email</label>
        <input class="form-input" id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $order?->customer_email) }}" required>
        @error('customer_email')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="customer_phone">Customer Phone</label>
        <input class="form-input" id="customer_phone" name="customer_phone" type="text" value="{{ old('customer_phone', $order?->customer_phone) }}">
        @error('customer_phone')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="quantity">Quantity</label>
        <input class="form-input" id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', $order?->quantity ?? 1) }}" required>
        @error('quantity')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="payment_status">Payment Status</label>
        <select class="form-input" id="payment_status" name="payment_status" required>
            @foreach ($paymentStatuses as $paymentStatus)
                <option value="{{ $paymentStatus }}" @selected(old('payment_status', $order?->payment_status ?? 'pending') === $paymentStatus)>
                    {{ ucfirst($paymentStatus) }}
                </option>
            @endforeach
        </select>
        @error('payment_status')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="ordered_at">Ordered At</label>
        <input class="form-input" id="ordered_at" name="ordered_at" type="datetime-local" value="{{ old('ordered_at', optional($order?->ordered_at)->format('Y-m-d\\TH:i') ?? now()->format('Y-m-d\\TH:i')) }}" required>
        @error('ordered_at')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row form-row--full">
        <label class="form-label" for="shipping_address">Shipping Address</label>
        <textarea class="form-textarea" id="shipping_address" name="shipping_address" rows="3">{{ old('shipping_address', $order?->shipping_address) }}</textarea>
        @error('shipping_address')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row form-row--full">
        <label class="form-label" for="notes">Notes</label>
        <textarea class="form-textarea" id="notes" name="notes" rows="5">{{ old('notes', $order?->notes) }}</textarea>
        @error('notes')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>
