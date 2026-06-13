<?php

namespace Tests\Feature\Api\V1;

use App\DTOs\UpdateOrderStatusDTO;
use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\Order\OrderService;

class InventoryTest extends ApiTestCase
{
    public function test_confirm_order_deducts_stock(): void
    {
        $product = $this->createProductWithStock(10);
        $order = $this->createPendingOrder($product, 3);

        app(OrderService::class)->updateStatus(
            $order->id,
            new UpdateOrderStatusDTO(status: OrderStatus::Confirmed),
        );

        $product->refresh();

        $this->assertSame(7, $product->stock_quantity);
        $this->assertSame(ProductStatus::Active, $product->status);
    }

    public function test_confirm_order_sets_out_of_stock_when_zero(): void
    {
        $product = $this->createProductWithStock(5);
        $order = $this->createPendingOrder($product, 5);

        app(OrderService::class)->updateStatus(
            $order->id,
            new UpdateOrderStatusDTO(status: OrderStatus::Confirmed),
        );

        $product->refresh();

        $this->assertSame(0, $product->stock_quantity);
        $this->assertSame(ProductStatus::OutOfStock, $product->status);
    }

    public function test_cancel_order_restores_stock(): void
    {
        $product = $this->createProductWithStock(10);
        $order = $this->createPendingOrder($product, 4);

        $orderService = app(OrderService::class);
        $orderService->updateStatus($order->id, new UpdateOrderStatusDTO(status: OrderStatus::Confirmed));
        $orderService->updateStatus($order->id, new UpdateOrderStatusDTO(status: OrderStatus::Cancelled));

        $product->refresh();

        $this->assertSame(10, $product->stock_quantity);
        $this->assertSame(ProductStatus::Active, $product->status);
    }

    public function test_confirm_order_blocks_negative_stock(): void
    {
        $product = $this->createProductWithStock(2);
        $order = $this->createPendingOrder($product, 5);

        $this->expectException(InsufficientStockException::class);

        app(OrderService::class)->updateStatus(
            $order->id,
            new UpdateOrderStatusDTO(status: OrderStatus::Confirmed),
        );
    }

    private function createPendingOrder(Product $product, int $quantity): Order
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::Pending,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name_snapshot' => $product->name,
            'product_sku_snapshot' => $product->sku,
            'quantity' => $quantity,
            'price_snapshot' => $product->regular_price,
            'subtotal' => bcmul((string) $product->regular_price, (string) $quantity, 2),
        ]);

        return $order->load('items');
    }
}
