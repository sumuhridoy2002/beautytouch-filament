<?php

namespace App\Contracts\Repositories;

use App\Models\CartItem;

interface CartItemRepositoryInterface
{
    public function findByCartAndProduct(int $cartId, int $productId): ?CartItem;

    public function upsert(int $cartId, int $productId, int $quantity, string $priceSnapshot): CartItem;

    public function delete(int $id): bool;

    public function updateQuantity(int $id, int $quantity): ?CartItem;

    public function findById(int $id): ?CartItem;
}
