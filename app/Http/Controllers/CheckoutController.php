<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cartItems = $this->cartItems($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('store.home');
        }

        return view('store.checkout', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartItems->sum(fn ($item) => $item['line_total']),
        ]);
    }

    public function process(Request $request): RedirectResponse
    {
        $cartItems = $this->cartItems($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:500'],
        ]);

        if (! config('services.stripe.key') || ! config('services.stripe.secret')) {
            return back()->withInput()->withErrors([
                'stripe' => 'Add STRIPE_KEY and STRIPE_SECRET in your .env file before checkout.',
            ]);
        }

        if (str_contains((string) config('services.stripe.key'), 'your_key_here') || str_contains((string) config('services.stripe.secret'), 'your_secret_here')) {
            return back()->withInput()->withErrors([
                'stripe' => 'Please add stripe api keys',
            ]);
        }

        $subtotal = $cartItems->sum(fn ($item) => $item['line_total']);

        $order = DB::transaction(function () use ($request, $validated, $cartItems, $subtotal) {
            $order = Order::create([
                'product_id' => $cartItems->first()['product']->id,
                'user_id' => $request->user()?->id,
                'order_number' => 'ORD-'.strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'quantity' => $cartItems->sum(fn ($item) => $item['quantity']),
                'unit_price' => $cartItems->first()['unit_price'],
                'total_price' => $subtotal,
                'payment_status' => 'pending',
                'status' => 'pending',
                'ordered_at' => now(),
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order;
        });

        $stripe = new StripeClient(config('services.stripe.secret'));

        try {
            $session = $stripe->checkout->sessions->create([
                'mode' => 'payment',
                'success_url' => route('checkout.success', [], true).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout.cancel', [], true),
                'customer_email' => $validated['customer_email'],
                'metadata' => [
                    'order_id' => (string) $order->id,
                    'order_number' => $order->order_number,
                ],
                'line_items' => $cartItems->map(fn ($item) => [
                    'quantity' => $item['quantity'],
                    'price_data' => [
                        'currency' => 'usd',
                        'unit_amount' => (int) round($item['unit_price'] * 100),
                        'product_data' => [
                            'name' => $item['product']->name,
                            'description' => $item['product']->description ?: 'Store purchase',
                        ],
                    ],
                ])->all(),
            ]);
        } catch (ApiErrorException $exception) {
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
                'notes' => $exception->getMessage(),
            ]);

            return back()->withInput()->withErrors([
                'stripe' => 'Stripe error: '.$exception->getMessage(),
            ]);
        }

        $order->update([
            'stripe_checkout_session_id' => $session->id,
        ]);

        return redirect($session->url);
    }

    public function success(Request $request): View|RedirectResponse
    {
        $sessionId = $request->string('session_id')->toString();

        if ($sessionId === '' || ! config('services.stripe.secret')) {
            return redirect()->route('store.home');
        }

        $stripe = new StripeClient(config('services.stripe.secret'));
        $checkoutSession = $stripe->checkout->sessions->retrieve($sessionId);
        $order = Order::with(['items.product'])
            ->where('stripe_checkout_session_id', $checkoutSession->id)
            ->firstOrFail();

        if ($checkoutSession->payment_status === 'paid') {
            $order->update([
                'status' => 'completed',
                'payment_status' => 'paid',
                'stripe_payment_intent_id' => is_string($checkoutSession->payment_intent) ? $checkoutSession->payment_intent : null,
            ]);

            $request->session()->forget('cart');
        }

        return view('store.success', [
            'order' => $order->fresh(['items.product']),
        ]);
    }

    public function cancel(): View
    {
        return view('store.cancel');
    }

    private function cartItems(Request $request): Collection
    {
        $cart = $request->session()->get('cart', []);

        return Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->map(function (Product $product) use ($cart) {
                $quantity = (int) ($cart[$product->id]['quantity'] ?? 0);
                $unitPrice = (float) $product->price;

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => round($unitPrice * $quantity, 2),
                ];
            })
            ->filter(fn ($item) => $item['quantity'] > 0)
            ->values();
    }
}
