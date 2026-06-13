<?php

namespace App\DTOs;

use App\Enums\CustomerStatus;

readonly class UpdateCustomerDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?CustomerStatus $status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: array_key_exists('name', $data) ? $data['name'] : null,
            phone: $data['phone'] ?? null,
            email: array_key_exists('email', $data) ? $data['email'] : null,
            status: isset($data['status'])
                ? ($data['status'] instanceof CustomerStatus ? $data['status'] : CustomerStatus::from($data['status']))
                : null,
        );
    }
}
