<?php

namespace App\Contracts\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface ProductImageRepositoryInterface
{
    public function syncForProduct(int $productId, array $images): Collection;

    public function deleteByProduct(int $productId): bool;
}
