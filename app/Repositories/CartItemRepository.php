<?php

namespace App\Repositories;

use App\Contracts\Repositories\CartItemRepositoryInterface;
use App\Models\CartItem;

class CartItemRepository implements CartItemRepositoryInterface
{
    /** @var list<string> */
    private array $defaultWith = ['product'];

    public function findByCartAndProduct(int $cartId, int $productId): ?CartItem
    {
        return CartItem::query()
            ->with($this->defaultWith)
            ->where('cart_id', $cartId)
            ->where('product_id', $productId)
            ->first();
    }

    public function upsert(int $cartId, int $productId, int $quantity, string $priceSnapshot): CartItem
    {
        $cartItem = CartItem::query()->updateOrCreate(
            [
                'cart_id' => $cartId,
                'product_id' => $productId,
            ],
            [
                'quantity' => $quantity,
                'price_snapshot' => $priceSnapshot,
            ]
        );

        return $cartItem->load($this->defaultWith);
    }

    public function delete(int $id): bool
    {
        $cartItem = CartItem::query()->find($id);

        if ($cartItem === null) {
            return false;
        }

        return (bool) $cartItem->delete();
    }

    public function updateQuantity(int $id, int $quantity): ?CartItem
    {
        $cartItem = CartItem::query()->find($id);

        if ($cartItem === null) {
            return null;
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cartItem->fresh($this->defaultWith);
    }

    public function findById(int $id): ?CartItem
    {
        return CartItem::query()
            ->with($this->defaultWith)
            ->find($id);
    }
}
