<?php

namespace App\Contracts\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface OrderItemRepositoryInterface
{
    public function createMany(int $orderId, array $items): Collection;

    public function findByOrder(int $orderId): Collection;
}
