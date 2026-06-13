<?php

namespace Tests\Feature\Api\V1;

use App\Enums\SettingKey;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Setting;
use App\Support\ProductPrice;

class OrderTest extends ApiTestCase
{
    public function test_checkout_creates_order_and_clears_cart(): void
    {
        Setting::factory()->create([
            'key' => SettingKey::DeliveryCharge->value,
            'value' => '5.00',
        ]);

        $customer = Customer::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $customer->id]);
        $product = $this->createProductWithStock(10, [
            'regular_price' => '25.00',
        ]);
        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price_snapshot' => ProductPrice::effective($product),
        ]);

        $response = $this->actingAsCustomer($customer)
            ->postJson('/api/v1/orders/checkout', [
                'phone' => $customer->phone,
                'address' => '123 Beauty Street, Dhaka',
            ]);

        $this->assertApiSuccess($response, 201);
        $response->assertJsonPath('message', 'Order placed successfully.');
        $response->assertJsonStructure([
            'data' => ['order_number', 'subtotal', 'total', 'items'],
        ]);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_order_items_store_product_snapshots(): void
    {
        $customer = Customer::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $customer->id]);
        $product = $this->createProductWithStock(10, [
            'name' => 'Glow Serum',
            'sku' => 'SKU-GLOW01',
            'regular_price' => '30.00',
        ]);
        $priceSnapshot = ProductPrice::effective($product);

        CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price_snapshot' => $priceSnapshot,
        ]);

        $this->actingAsCustomer($customer)
            ->postJson('/api/v1/orders/checkout', [
                'phone' => $customer->phone,
                'address' => '456 Glow Avenue',
            ])
            ->assertCreated();

        $order = Order::query()->with('items')->first();

        $this->assertNotNull($order);
        $this->assertCount(1, $order->items);
        $this->assertSame('Glow Serum', $order->items->first()->product_name_snapshot);
        $this->assertSame('SKU-GLOW01', $order->items->first()->product_sku_snapshot);
        $this->assertSame($priceSnapshot, $order->items->first()->price_snapshot);
    }
}
