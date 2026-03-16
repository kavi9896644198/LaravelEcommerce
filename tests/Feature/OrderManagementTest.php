<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

test('authenticated users can create orders', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'name' => 'Laptop Stand',
        'sku' => 'LS-200',
        'price' => 50.00,
        'stock' => 30,
        'description' => 'Aluminium stand',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->post(route('orders.store'), [
        'product_id' => $product->id,
        'customer_name' => 'Ali Khan',
        'customer_email' => 'ali@example.com',
        'customer_phone' => '1234567890',
        'quantity' => 2,
        'status' => 'pending',
        'payment_status' => 'pending',
        'ordered_at' => now()->toDateTimeString(),
        'shipping_address' => 'Street 1, Lahore',
        'notes' => 'Urgent dispatch',
    ]);

    $response->assertRedirect(route('orders.index'));

    $this->assertDatabaseHas('orders', [
        'product_id' => $product->id,
        'customer_email' => 'ali@example.com',
        'quantity' => 2,
        'total_price' => 100.00,
    ]);
});

test('authenticated users can update orders', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'name' => 'Desk Lamp',
        'sku' => 'DL-220',
        'price' => 25.00,
        'stock' => 15,
        'description' => 'LED lamp',
        'is_active' => true,
    ]);

    $order = Order::create([
        'product_id' => $product->id,
        'user_id' => $user->id,
        'customer_name' => 'Sara Ahmed',
        'customer_email' => 'sara@example.com',
        'quantity' => 1,
        'unit_price' => 25.00,
        'total_price' => 25.00,
        'status' => 'pending',
        'ordered_at' => now(),
        'notes' => null,
    ]);

    $response = $this->actingAs($user)->put(route('orders.update', $order), [
        'product_id' => $product->id,
        'customer_name' => 'Sara Ahmed',
        'customer_email' => 'sara@example.com',
        'customer_phone' => '1234567890',
        'quantity' => 3,
        'status' => 'processing',
        'payment_status' => 'paid',
        'ordered_at' => now()->addHour()->toDateTimeString(),
        'shipping_address' => 'Street 2, Karachi',
        'notes' => 'Packed',
    ]);

    $response->assertRedirect(route('orders.index'));

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'quantity' => 3,
        'status' => 'processing',
        'payment_status' => 'paid',
        'total_price' => 75.00,
    ]);
});

test('authenticated users can delete orders', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'name' => 'Desk Lamp',
        'sku' => 'DL-221',
        'price' => 25.00,
        'stock' => 15,
        'description' => 'LED lamp',
        'is_active' => true,
    ]);

    $order = Order::create([
        'product_id' => $product->id,
        'user_id' => $user->id,
        'order_number' => 'ADM-DELETE1',
        'customer_name' => 'Delete Me',
        'customer_email' => 'delete@example.com',
        'customer_phone' => '1234567890',
        'shipping_address' => 'Address',
        'quantity' => 1,
        'unit_price' => 25.00,
        'total_price' => 25.00,
        'payment_status' => 'pending',
        'status' => 'pending',
        'ordered_at' => now(),
    ]);

    $response = $this->actingAs($user)->delete(route('orders.destroy', $order));

    $response->assertRedirect(route('orders.index'));
    $this->assertDatabaseMissing('orders', ['id' => $order->id]);
});
