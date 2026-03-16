<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $this->cartItems($request);

        return view('store.cart', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartItems->sum(fn ($item) => $item['line_total']),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);
        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;
        $cart[$product->id] = [
            'quantity' => min($currentQuantity + (int) $validated['quantity'], max($product->stock, 1)),
        ];

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Product added to cart.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);

        if (! isset($cart[$product->id])) {
            return redirect()->route('cart.index');
        }

        $cart[$product->id]['quantity'] = min((int) $validated['quantity'], max($product->stock, 1));
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Cart updated successfully.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Product removed from cart.');
    }

    private function cartItems(Request $request): Collection
    {
        $cart = $request->session()->get('cart', []);

        return Product::whereIn('id', array_keys($cart))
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
