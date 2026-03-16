<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        return view('store.index', [
            'products' => Product::where('is_active', true)->latest()->paginate(9),
            'featuredProducts' => Product::where('is_active', true)->latest()->take(3)->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('store.show', [
            'product' => $product,
            'relatedProducts' => Product::where('is_active', true)
                ->whereKeyNot($product->id)
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}
