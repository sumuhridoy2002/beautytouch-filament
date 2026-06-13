<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class OrderRepository implements OrderRepositoryInterface
{
    /** @var list<string> */
    private array $defaultWith = ['customer', 'items.product'];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->applyFilters(Order::query()->with($this->defaultWith), $filters)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return Order::query()
            ->with($this->defaultWith)
            ->where('order_number', $orderNumber)
            ->first();
    }

    public function findById(int $id): ?Order
    {
        return Order::query()
            ->with($this->defaultWith)
            ->find($id);
    }

    public function create(array $data): Order
    {
        $order = Order::query()->create($data);

        return $order->load($this->defaultWith);
    }

    public function updateStatus(int $id, OrderStatus $status): ?Order
    {
        $order = $this->findById($id);

        if ($order === null) {
            return null;
        }

        $order->update(['status' => $status]);

        return $order->fresh($this->defaultWith);
    }

    public function getTodayOrderCount(): int
    {
        return Order::query()
            ->whereDate('created_at', Carbon::today())
            ->count();
    }

    private function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $status = $filters['status'] instanceof OrderStatus
                ? $filters['status']
                : OrderStatus::from($filters['status']);

            $query->where('status', $status);
        }

        if (! empty($filters['customer_id'])) {
            $query->where('customer_id', (int) $filters['customer_id']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('order_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return $query;
    }
}
