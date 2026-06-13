<?php

namespace App\Repositories;

use App\Contracts\Repositories\CartRepositoryInterface;
use App\Models\Cart;

class CartRepository implements CartRepositoryInterface
{
    /** @var list<string> */
    private array $defaultWith = ['items.product'];

    public function findOrCreateForCustomer(int $customerId): Cart
    {
        return Cart::query()
            ->with($this->defaultWith)
            ->firstOrCreate(['customer_id' => $customerId]);
    }

    public function findWithItems(int $cartId): ?Cart
    {
        return Cart::query()
            ->with($this->defaultWith)
            ->find($cartId);
    }

    public function clear(int $cartId): bool
    {
        $cart = $this->findWithItems($cartId);

        if ($cart === null) {
            return false;
        }

        $cart->items()->delete();

        return true;
    }
}
