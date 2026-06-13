<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 20, 500);
        $deliveryCharge = '5.00';
        $discount = '0.00';
        $total = bcadd(bcsub((string) $subtotal, $discount, 2), $deliveryCharge, 2);

        return [
            'customer_id' => Customer::factory(),
            'order_number' => 'BT-'.now()->format('Ymd').'-'.fake()->unique()->numerify('####'),
            'subtotal' => $subtotal,
            'delivery_charge' => $deliveryCharge,
            'discount' => $discount,
            'total' => $total,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Pending,
            'phone' => '+1'.fake()->numerify('##########'),
            'address' => fake()->address(),
            'notes' => null,
        ];
    }
}
