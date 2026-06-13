<?php

namespace App\Contracts\Repositories;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findBySlug(string $slug): ?Product;

    public function findBySku(string $sku): ?Product;

    public function search(string $query, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Product;

    public function create(array $data): Product;

    public function update(int $id, array $data): ?Product;

    public function delete(int $id): bool;

    public function decrementStock(int $id, int $quantity): bool;

    public function updateStatus(int $id, ProductStatus $status): ?Product;
}
