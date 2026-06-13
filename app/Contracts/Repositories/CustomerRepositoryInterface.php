<?php

namespace App\Contracts\Repositories;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerRepositoryInterface
{
    public function findByPhone(string $phone): ?Customer;

    public function findById(int $id): ?Customer;

    public function create(array $data): Customer;

    public function update(int $id, array $data): ?Customer;

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;
}
