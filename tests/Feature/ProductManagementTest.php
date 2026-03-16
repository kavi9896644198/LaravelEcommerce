<?php

use App\Models\Product;
use App\Models\User;

test('authenticated users can create products', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('products.store'), [
        'name' => 'Gaming Mouse',
        'sku' => 'GM-100',
        'price' => '59.99',
        'stock' => 20,
        'description' => 'Wireless mouse',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', [
        'name' => 'Gaming Mouse',
        'sku' => 'GM-100',
        'stock' => 20,
    ]);
});

test('authenticated users can update products', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'name' => 'Keyboard',
        'sku' => 'KB-101',
        'price' => 89.00,
        'stock' => 10,
        'description' => 'Mechanical keyboard',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->put(route('products.update', $product), [
        'name' => 'Mechanical Keyboard',
        'sku' => 'KB-101',
        'price' => '99.00',
        'stock' => 12,
        'description' => 'Updated keyboard',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Mechanical Keyboard',
        'stock' => 12,
    ]);
});

test('authenticated users can delete products', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'name' => 'Mouse Pad',
        'sku' => 'MP-333',
        'price' => 15.00,
        'stock' => 50,
        'description' => 'Desk mat',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->delete(route('products.destroy', $product));

    $response->assertRedirect(route('products.index'));
    $this->assertDatabaseMissing('products', ['id' => $product->id]);
});
