<?php

namespace App\DTOs;

readonly class VerifyOtpDTO
{
    public function __construct(
        public string $phone,
        public string $otp,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            otp: $data['otp'],
        );
    }
}
