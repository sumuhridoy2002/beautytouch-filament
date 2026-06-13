<?php

namespace App\DTOs;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;

readonly class UpdateOrderStatusDTO
{
    public function __construct(
        public OrderStatus $status,
        public ?PaymentStatus $paymentStatus = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            status: $data['status'] instanceof OrderStatus
                ? $data['status']
                : OrderStatus::from($data['status']),
            paymentStatus: isset($data['payment_status'])
                ? ($data['payment_status'] instanceof PaymentStatus ? $data['payment_status'] : PaymentStatus::from($data['payment_status']))
                : null,
        );
    }
}
