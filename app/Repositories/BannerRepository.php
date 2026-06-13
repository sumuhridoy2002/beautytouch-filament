<?php

namespace App\Repositories;

use App\Contracts\Repositories\BannerRepositoryInterface;
use App\Enums\BannerStatus;
use App\Models\Banner;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class BannerRepository implements BannerRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->applyFilters(Banner::query(), $filters)
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function findActive(): Collection
    {
        return Banner::query()
            ->where('status', BannerStatus::Active)
            ->orderBy('sort_order')
            ->get();
    }

    public function create(array $data): Banner
    {
        return Banner::query()->create($data);
    }

    public function update(int $id, array $data): ?Banner
    {
        $banner = $this->findById($id);

        if ($banner === null) {
            return null;
        }

        $banner->update($data);

        return $banner->fresh();
    }

    public function delete(int $id): bool
    {
        $banner = $this->findById($id);

        if ($banner === null) {
            return false;
        }

        return (bool) $banner->delete();
    }

    public function findById(int $id): ?Banner
    {
        return Banner::query()->find($id);
    }

    private function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $status = $filters['status'] instanceof BannerStatus
                ? $filters['status']
                : BannerStatus::from($filters['status']);

            $query->where('status', $status);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where('title', 'like', "%{$search}%");
        }

        return $query;
    }
}
