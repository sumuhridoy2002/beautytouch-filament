<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Support\ProductPrice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartItem>
 */
class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition(): array
    {
        return [
            'cart_id' => Cart::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 3),
            'price_snapshot' => '0.00',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (CartItem $cartItem): void {
            if ($cartItem->price_snapshot === '0.00' && $cartItem->product_id) {
                $product = Product::query()->find($cartItem->product_id);

                if ($product !== null) {
                    $cartItem->price_snapshot = ProductPrice::effective($product);
                }
            }
        });
    }
}
