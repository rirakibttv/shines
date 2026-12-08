<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'AS-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
            'view_token_hash' => hash('sha256', Str::random(64)),
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'phone' => fake()->numerify('01#########'),
            'email' => fake()->safeEmail(),
            'district' => fake()->city(),
            'address' => fake()->address(),
            'delivery_note' => null,
            'subtotal' => 950,
            'delivery_fee' => 80,
            'total' => 1030,
            'status' => 'pending',
        ];
    }
}
