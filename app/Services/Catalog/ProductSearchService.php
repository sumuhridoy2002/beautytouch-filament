<?php

namespace App\Services\Catalog;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Enums\ProductStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductSearchService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 15);
        $query = $filters['search'] ?? $filters['q'] ?? null;

        if ($query !== null && $query !== '') {
            return $this->search($query, $filters);
        }

        $apiFilters = array_merge($filters, [
            'status' => $filters['status'] ?? ProductStatus::Active->value,
        ]);

        return $this->productRepository->paginate($apiFilters, $perPage);
    }

    public function search(string $query, array $filters = []): LengthAwarePaginator
    {
        $filters['status'] = $filters['status'] ?? ProductStatus::Active->value;

        return $this->productRepository->search($query, $filters);
    }
}
