<?php

namespace App\DTOs;

use App\Enums\CustomerStatus;

readonly class CreateCustomerDTO
{
    public function __construct(
        public string $phone,
        public ?string $name = null,
        public ?string $email = null,
        public CustomerStatus $status = CustomerStatus::Active,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            status: isset($data['status'])
                ? ($data['status'] instanceof CustomerStatus ? $data['status'] : CustomerStatus::from($data['status']))
                : CustomerStatus::Active,
        );
    }
}
