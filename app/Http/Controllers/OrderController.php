<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => Order::with(['product', 'items'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('orders.create', [
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'statuses' => $this->statuses(),
            'paymentStatuses' => $this->paymentStatuses(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['product', 'items.product', 'user']);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrder($request);
        $product = Product::findOrFail($validated['product_id']);

        $order = Order::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'order_number' => 'ADM-'.strtoupper(Str::random(8)),
            'customer_phone' => $validated['customer_phone'] ?? null,
            'shipping_address' => $validated['shipping_address'] ?? 'Admin-created order',
            'unit_price' => $product->price,
            'total_price' => round((float) $product->price * (int) $validated['quantity'], 2),
            'payment_status' => $validated['payment_status'],
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => (int) $validated['quantity'],
            'unit_price' => $product->price,
            'line_total' => round((float) $product->price * (int) $validated['quantity'], 2),
        ]);

        return redirect()->route('orders.index')->with('status', 'Order created successfully.');
    }

    public function edit(Order $order): View
    {
        return view('orders.edit', [
            'order' => $order,
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'statuses' => $this->statuses(),
            'paymentStatuses' => $this->paymentStatuses(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateOrder($request);
        $product = Product::findOrFail($validated['product_id']);

        $order->update([
            ...$validated,
            'customer_phone' => $validated['customer_phone'] ?? null,
            'shipping_address' => $validated['shipping_address'] ?? $order->shipping_address,
            'unit_price' => $product->price,
            'total_price' => round((float) $product->price * (int) $validated['quantity'], 2),
            'payment_status' => $validated['payment_status'],
        ]);

        $order->items()->delete();
        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => (int) $validated['quantity'],
            'unit_price' => $product->price,
            'line_total' => round((float) $product->price * (int) $validated['quantity'], 2),
        ]);

        return redirect()->route('orders.index')->with('status', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('status', 'Order deleted successfully.');
    }

    /**
     * @return array<int, string>
     */
    private function statuses(): array
    {
        return ['pending', 'processing', 'completed', 'cancelled'];
    }

    /**
     * @return array<int, string>
     */
    private function paymentStatuses(): array
    {
        return ['pending', 'paid', 'failed'];
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in($this->statuses())],
            'payment_status' => ['required', Rule::in($this->paymentStatuses())],
            'ordered_at' => ['required', 'date'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
