<?php

namespace App\Repositories;

use App\Contracts\Repositories\BrandRepositoryInterface;
use App\Enums\BrandStatus;
use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class BrandRepository implements BrandRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->applyFilters(Brand::query(), $filters)
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Brand
    {
        return Brand::query()->find($id);
    }

    public function findBySlug(string $slug): ?Brand
    {
        return Brand::query()->where('slug', $slug)->first();
    }

    public function create(array $data): Brand
    {
        return Brand::query()->create($data);
    }

    public function update(int $id, array $data): ?Brand
    {
        $brand = $this->findById($id);

        if ($brand === null) {
            return null;
        }

        $brand->update($data);

        return $brand->fresh();
    }

    public function delete(int $id): bool
    {
        $brand = $this->findById($id);

        if ($brand === null) {
            return false;
        }

        return (bool) $brand->delete();
    }

    public function findActive(): Collection
    {
        return Brand::query()
            ->where('status', BrandStatus::Active)
            ->orderBy('name')
            ->get();
    }

    private function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $status = $filters['status'] instanceof BrandStatus
                ? $filters['status']
                : BrandStatus::from($filters['status']);

            $query->where('status', $status);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
