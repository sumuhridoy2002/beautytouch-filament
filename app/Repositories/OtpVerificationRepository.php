<?php

namespace App\Repositories;

use App\Contracts\Repositories\OtpVerificationRepositoryInterface;
use App\Models\OtpVerification;
use Illuminate\Support\Carbon;

class OtpVerificationRepository implements OtpVerificationRepositoryInterface
{
    public function create(array $data): OtpVerification
    {
        return OtpVerification::query()->create($data);
    }

    public function findValid(string $phone, string $otp): ?OtpVerification
    {
        return OtpVerification::query()
            ->where('phone', $phone)
            ->where('otp', $otp)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
    }

    public function invalidateForPhone(string $phone): int
    {
        return OtpVerification::query()
            ->where('phone', $phone)
            ->whereNull('verified_at')
            ->update(['verified_at' => now()]);
    }

    public function countRecentByPhone(string $phone, int $withinMinutes = 15): int
    {
        return OtpVerification::query()
            ->where('phone', $phone)
            ->where('created_at', '>=', Carbon::now()->subMinutes($withinMinutes))
            ->count();
    }
}
