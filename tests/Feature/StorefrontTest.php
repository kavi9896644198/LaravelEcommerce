<?php

use App\Models\Product;

test('storefront home page renders active products', function () {
    $product = Product::create([
        'name' => 'Smart Speaker',
        'sku' => 'SS-900',
        'price' => 49.99,
        'stock' => 12,
        'description' => 'Voice-enabled speaker',
        'is_active' => true,
    ]);

    $response = $this->get(route('store.home'));

    $response->assertOk();
    $response->assertSee($product->name);
});

test('users can add products to cart', function () {
    $product = Product::create([
        'name' => 'Webcam',
        'sku' => 'WC-901',
        'price' => 29.99,
        'stock' => 8,
        'description' => 'HD webcam',
        'is_active' => true,
    ]);

    $response = $this->post(route('cart.store', $product), [
        'quantity' => 2,
    ]);

    $response->assertRedirect(route('cart.index'));
    $this->assertEquals(2, session('cart')[$product->id]['quantity']);
});
