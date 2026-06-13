<?php

namespace App\Contracts\Repositories;

use App\Models\OtpVerification;

interface OtpVerificationRepositoryInterface
{
    public function create(array $data): OtpVerification;

    public function findValid(string $phone, string $otp): ?OtpVerification;

    public function invalidateForPhone(string $phone): int;

    public function countRecentByPhone(string $phone, int $withinMinutes = 15): int;
}
