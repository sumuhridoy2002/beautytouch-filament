<?php

namespace App\Services\Order;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Enums\ProductStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;

class InventoryService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    public function deductStock(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            $product = $this->productRepository->findById($item->product_id);

            if ($product === null) {
                throw new InsufficientStockException("Product [{$item->product_id}] not found.");
            }

            if ($product->stock_quantity < $item->quantity) {
                throw new InsufficientStockException(
                    "Insufficient stock for product [{$product->sku}].",
                );
            }

            $deducted = $this->productRepository->decrementStock($product->id, $item->quantity);

            if (! $deducted) {
                throw new InsufficientStockException(
                    "Failed to deduct stock for product [{$product->sku}].",
                );
            }
        }
    }

    public function restoreStock(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            $product = $this->productRepository->findById($item->product_id);

            if ($product === null) {
                continue;
            }

            $newStock = $product->stock_quantity + $item->quantity;
            $updateData = ['stock_quantity' => $newStock];

            if ($newStock > 0 && $product->status === ProductStatus::OutOfStock) {
                $updateData['status'] = ProductStatus::Active;
            }

            $this->productRepository->update($product->id, $updateData);
        }
    }
}
