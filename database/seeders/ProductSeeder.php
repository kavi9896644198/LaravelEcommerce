<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Aurora Wireless Headphones', 'sku' => 'AWH-101', 'price' => 79.99, 'stock' => 25, 'description' => 'Noise-controlled wireless headphones with 30-hour battery life.', 'is_active' => true],
            ['name' => 'Atlas Mechanical Keyboard', 'sku' => 'AMK-202', 'price' => 109.00, 'stock' => 18, 'description' => 'Full-size mechanical keyboard with tactile switches and white backlight.', 'is_active' => true],
            ['name' => 'Nova 4K Monitor', 'sku' => 'N4K-303', 'price' => 289.50, 'stock' => 10, 'description' => '27-inch 4K UHD monitor designed for creative work and clear visuals.', 'is_active' => true],
            ['name' => 'Orbit USB-C Dock', 'sku' => 'OUD-404', 'price' => 64.25, 'stock' => 32, 'description' => 'Compact USB-C docking station with HDMI, USB-A, and Ethernet ports.', 'is_active' => true],
            ['name' => 'Pulse Ergonomic Chair', 'sku' => 'PEC-505', 'price' => 349.00, 'stock' => 7, 'description' => 'Adjustable ergonomic office chair with lumbar support and breathable mesh.', 'is_active' => true],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }
    }
}
