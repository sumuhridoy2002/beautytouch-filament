<?php

namespace App\Services\Customer;

use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\DTOs\CreateCustomerDTO;
use App\DTOs\UpdateCustomerDTO;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->customerRepository->paginate($filters, $perPage);
    }

    public function findById(int $id): ?Customer
    {
        return $this->customerRepository->findById($id);
    }

    public function create(CreateCustomerDTO $dto): Customer
    {
        return $this->customerRepository->create([
            'phone' => $dto->phone,
            'name' => $dto->name,
            'email' => $dto->email,
            'status' => $dto->status,
        ]);
    }

    public function update(int $id, UpdateCustomerDTO $dto): ?Customer
    {
        $data = array_filter([
            'name' => $dto->name,
            'phone' => $dto->phone,
            'email' => $dto->email,
            'status' => $dto->status,
        ], fn ($value) => $value !== null);

        if ($data === []) {
            return $this->customerRepository->findById($id);
        }

        return $this->customerRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $customer = $this->customerRepository->findById($id);

        if ($customer === null) {
            return false;
        }

        return (bool) $customer->delete();
    }
}
