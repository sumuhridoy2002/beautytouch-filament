<?php

namespace App\Contracts\Repositories;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findByOrderNumber(string $orderNumber): ?Order;

    public function findById(int $id): ?Order;

    public function create(array $data): Order;

    public function updateStatus(int $id, OrderStatus $status): ?Order;

    public function getTodayOrderCount(): int;
}
