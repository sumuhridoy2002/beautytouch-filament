<?php

namespace Tests\Feature\Api\V1;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Support\ProductPrice;

class CartTest extends ApiTestCase
{
    public function test_add_item_stores_price_snapshot(): void
    {
        $customer = Customer::factory()->create();
        $product = $this->createProductWithStock(10, [
            'regular_price' => '50.00',
            'sale_price' => '39.99',
        ]);

        $response = $this->actingAsCustomer($customer)
            ->postJson('/api/v1/cart/items', [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

        $this->assertApiSuccess($response);
        $response->assertJsonPath('message', 'Item added to cart.');
        $response->assertJsonPath('data.items.0.price_snapshot', ProductPrice::effective($product));
        $response->assertJsonPath('data.items.0.quantity', 2);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price_snapshot' => ProductPrice::effective($product),
        ]);
    }

    public function test_update_item_quantity(): void
    {
        $customer = Customer::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $customer->id]);
        $product = $this->createProductWithStock(10);
        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAsCustomer($customer)
            ->putJson("/api/v1/cart/items/{$cartItem->id}", [
                'quantity' => 4,
            ]);

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.items.0.quantity', 4);

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 4,
        ]);
    }

    public function test_remove_item_from_cart(): void
    {
        $customer = Customer::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $customer->id]);
        $product = $this->createProductWithStock(10);
        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
        ]);

        $response = $this->actingAsCustomer($customer)
            ->deleteJson("/api/v1/cart/items/{$cartItem->id}");

        $this->assertApiSuccess($response);
        $response->assertJsonPath('message', 'Item removed from cart.');
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }

    public function test_clear_cart_removes_all_items(): void
    {
        $customer = Customer::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $customer->id]);
        CartItem::factory()->count(2)->create(['cart_id' => $cart->id]);

        $response = $this->actingAsCustomer($customer)
            ->deleteJson('/api/v1/cart');

        $this->assertApiSuccess($response);
        $response->assertJsonPath('message', 'Cart cleared.');
        $this->assertDatabaseCount('cart_items', 0);
    }
}
