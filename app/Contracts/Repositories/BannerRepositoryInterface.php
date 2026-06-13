<?php

namespace App\Contracts\Repositories;

use App\Models\Banner;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BannerRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findActive(): Collection;

    public function create(array $data): Banner;

    public function update(int $id, array $data): ?Banner;

    public function delete(int $id): bool;

    public function findById(int $id): ?Banner;
}
