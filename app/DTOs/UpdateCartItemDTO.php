<?php

namespace App\DTOs;

readonly class UpdateCartItemDTO
{
    public function __construct(
        public int $quantity,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            quantity: (int) $data['quantity'],
        );
    }
}
