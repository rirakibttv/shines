<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'sku' => fake()->unique()->bothify('AMG-####'),
            'description' => fake()->sentence(),
            'category' => fake()->randomElement(['car-wash', 'polish', 'tyre', 'bike']),
            'size_label' => fake()->randomElement(['২০০ মিলি', '৫০০ মিলি', '৫ লিটার']),
            'price' => fake()->numberBetween(100, 2500),
            'compare_at_price' => null,
            'image_url' => null,
            'stock' => fake()->numberBetween(0, 100),
            'badge' => null,
            'is_active' => true,
            'is_featured' => false,
        ];
    }
}
