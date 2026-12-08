<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['sku' => 'AMG-FG-5L-STR', 'name' => 'Amigo Foaming Gel 5 Liter — Strawberry', 'slug' => 'amigo-foaming-gel-5l-strawberry', 'category' => 'car-wash', 'size_label' => '৫ লিটার', 'price' => 950, 'badge' => 'বেস্ট সেলার', 'stock' => 40, 'is_featured' => true],
            ['sku' => 'AMG-IGP-200', 'name' => 'Amigo Instant Glossy Polish 200ml', 'slug' => 'amigo-instant-glossy-polish-200ml', 'category' => 'polish', 'size_label' => '২০০ মিলি', 'price' => 285, 'badge' => 'জনপ্রিয়', 'stock' => 60, 'is_featured' => true],
            ['sku' => 'AMG-WW-500', 'name' => 'Amigo Waterless Wash 500ml', 'slug' => 'amigo-waterless-wash-500ml', 'category' => 'car-wash', 'size_label' => '৫০০ মিলি', 'price' => 190, 'badge' => null, 'stock' => 80, 'is_featured' => true],
            ['sku' => 'AMG-TG-90A', 'name' => 'Amigo Tyre Gel — Grade 90A', 'slug' => 'amigo-tyre-gel-grade-90a', 'category' => 'tyre', 'size_label' => 'অ্যান্টি-পাংচার', 'price' => 220, 'compare_at_price' => 250, 'badge' => 'অফার', 'stock' => 50, 'is_featured' => true],
            ['sku' => 'AMG-FG-5L-LEM', 'name' => 'Amigo Foaming Gel 5 Liter — Lemon', 'slug' => 'amigo-foaming-gel-5l-lemon', 'category' => 'car-wash', 'size_label' => '৫ লিটার', 'price' => 950, 'badge' => null, 'stock' => 35, 'is_featured' => false],
            ['sku' => 'AMG-BIKE-COMBO', 'name' => 'Amigo Waterless Bike Wash & Polish Combo', 'slug' => 'amigo-waterless-bike-wash-polish-combo', 'category' => 'bike', 'size_label' => 'কম্বো প্যাক', 'price' => 690, 'compare_at_price' => 850, 'badge' => 'সাশ্রয়ী কম্বো', 'stock' => 30, 'is_featured' => false],
            ['sku' => 'AMG-TG-65A', 'name' => 'Amigo Tyre Gel — Grade 65A', 'slug' => 'amigo-tyre-gel-grade-65a', 'category' => 'tyre', 'size_label' => 'অ্যান্টি-পাংচার', 'price' => 180, 'compare_at_price' => 220, 'badge' => 'অফার', 'stock' => 45, 'is_featured' => false],
            ['sku' => 'AMG-CAR-COMBO', 'name' => 'Amigo Car Wash Combo Pack', 'slug' => 'amigo-car-wash-combo-pack', 'category' => 'polish', 'size_label' => 'কম্বো প্যাক', 'price' => 1290, 'compare_at_price' => 1920, 'badge' => 'সাশ্রয়ী কম্বো', 'stock' => 20, 'is_featured' => false],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                [
                    ...$product,
                    'description' => $product['name'].' — গাড়ি ও বাইকের নিয়মিত পরিচর্যার জন্য।',
                    'image_url' => null,
                    'is_active' => true,
                ],
            );
        }
    }
}
