<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = ['XS', 'S', 'M', 'L', 'XL'];
        $colors = [
            ['name' => 'White', 'code' => '#FFFFFF'],
            ['name' => 'Black', 'code' => '#000000'],
            ['name' => 'Navy', 'code' => '#1e3a5f'],
            ['name' => 'Gray', 'code' => '#6b7280'],
            ['name' => 'Beige', 'code' => '#d4b896'],
        ];

        $categories = Category::whereNotNull('parent_id')->pluck('id')->toArray();
        if (empty($categories)) {
            $categories = Category::pluck('id')->toArray();
        }

        $products = [
            [
                'name' => 'Premium Cotton T-Shirt',
                'slug' => 'premium-cotton-tshirt',
                'description' => 'Soft, breathable cotton tee. A wardrobe essential with a relaxed fit.',
                'price' => 24.90,
                'sale_price' => null,
                'is_featured' => true,
            ],
            [
                'name' => 'Oversized Hoodie',
                'slug' => 'oversized-hoodie',
                'description' => 'Cozy oversized hoodie with a modern fit. Perfect for layering.',
                'price' => 39.90,
                'sale_price' => 34.90,
                'is_featured' => true,
            ],
            [
                'name' => 'Essential Crewneck Sweatshirt',
                'slug' => 'essential-crewneck-sweatshirt',
                'description' => 'Classic crewneck in soft fleece. Timeless comfort.',
                'price' => 29.90,
                'sale_price' => null,
                'is_featured' => true,
            ],
            [
                'name' => 'High-Waist Wide Leg Pants',
                'slug' => 'high-waist-wide-leg-pants',
                'description' => 'Flowing wide leg pants with a high waist. Elegant and comfortable.',
                'price' => 49.90,
                'sale_price' => null,
                'is_featured' => false,
            ],
            [
                'name' => 'Lightweight Parka',
                'slug' => 'lightweight-parka',
                'description' => 'Water-resistant parka with a clean design. Lightweight protection.',
                'price' => 79.90,
                'sale_price' => 59.90,
                'is_featured' => true,
            ],
            [
                'name' => 'Ribbed Knit Sweater',
                'slug' => 'ribbed-knit-sweater',
                'description' => 'Ribbed knit sweater in a relaxed fit. Perfect for cool days.',
                'price' => 44.90,
                'sale_price' => null,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $index => $p) {
            $categoryId = $categories[array_rand($categories)];
            $product = Product::create([
                'category_id' => $categoryId,
                'name' => $p['name'],
                'slug' => $p['slug'],
                'description' => $p['description'],
                'short_description' => Str::limit($p['description'], 80),
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
                'image' => null,
                'is_featured' => $p['is_featured'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);

            $variantIndex = 0;
            foreach (array_slice($colors, 0, 3) as $color) {
                foreach (['S', 'M', 'L'] as $size) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => strtoupper(Str::substr($product->slug, 0, 4)) . '-' . $variantIndex . '-' . Str::random(4),
                        'size' => $size,
                        'color' => $color['name'],
                        'color_code' => $color['code'],
                        'stock' => rand(5, 50),
                    ]);
                    $variantIndex++;
                }
            }
        }
    }
}
