<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\ProductPrice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 3);
        $price = fake()->randomFloat(2, 10, 200);
        $subtotal = bcmul((string) $price, (string) $quantity, 2);

        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'product_name_snapshot' => fake()->words(3, true),
            'product_sku_snapshot' => strtoupper(fake()->bothify('SKU-####')),
            'price_snapshot' => $price,
            'quantity' => $quantity,
            'subtotal' => $subtotal,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (OrderItem $orderItem): void {
            if ($orderItem->product_id) {
                $product = Product::query()->find($orderItem->product_id);

                if ($product !== null) {
                    $orderItem->product_name_snapshot = $product->name;
                    $orderItem->product_sku_snapshot = $product->sku;
                    $orderItem->price_snapshot = ProductPrice::effective($product);
                    $orderItem->subtotal = bcmul(
                        (string) $orderItem->price_snapshot,
                        (string) $orderItem->quantity,
                        2,
                    );
                }
            }
        });
    }
}
