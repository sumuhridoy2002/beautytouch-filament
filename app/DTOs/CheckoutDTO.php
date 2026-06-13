<?php

namespace App\DTOs;

use App\Enums\PaymentMethod;

readonly class CheckoutDTO
{
    public function __construct(
        public string $phone,
        public string $address,
        public ?string $notes = null,
        public PaymentMethod $paymentMethod = PaymentMethod::Cod,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            address: $data['address'],
            notes: $data['notes'] ?? null,
            paymentMethod: isset($data['payment_method'])
                ? ($data['payment_method'] instanceof PaymentMethod ? $data['payment_method'] : PaymentMethod::from($data['payment_method']))
                : PaymentMethod::Cod,
        );
    }
}
