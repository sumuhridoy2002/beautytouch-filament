<?php

namespace App\Contracts\Repositories;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BrandRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Brand;

    public function findBySlug(string $slug): ?Brand;

    public function create(array $data): Brand;

    public function update(int $id, array $data): ?Brand;

    public function delete(int $id): bool;

    public function findActive(): Collection;
}
