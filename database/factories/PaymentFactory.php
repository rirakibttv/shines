<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => 'cash_on_delivery',
            'status' => 'pending',
            'amount' => 1030,
            'sender_phone' => null,
            'transaction_id' => null,
            'verified_by' => null,
            'paid_at' => null,
            'admin_note' => null,
        ];
    }
}
