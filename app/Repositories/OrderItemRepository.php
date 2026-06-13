<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderItemRepositoryInterface;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderItemRepository implements OrderItemRepositoryInterface
{
    /** @var list<string> */
    private array $defaultWith = ['product'];

    public function createMany(int $orderId, array $items): Collection
    {
        return DB::transaction(function () use ($orderId, $items): Collection {
            $createdItems = collect();

            foreach ($items as $item) {
                $createdItems->push(
                    OrderItem::query()->create([
                        'order_id' => $orderId,
                        ...$item,
                    ])
                );
            }

            return OrderItem::query()
                ->with($this->defaultWith)
                ->whereIn('id', $createdItems->pluck('id'))
                ->get();
        });
    }

    public function findByOrder(int $orderId): Collection
    {
        return OrderItem::query()
            ->with($this->defaultWith)
            ->where('order_id', $orderId)
            ->get();
    }
}
