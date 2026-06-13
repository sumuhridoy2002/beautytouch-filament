<?php

namespace App\Contracts\Repositories;

use App\Models\Cart;

interface CartRepositoryInterface
{
    public function findOrCreateForCustomer(int $customerId): Cart;

    public function findWithItems(int $cartId): ?Cart;

    public function clear(int $cartId): bool;
}
