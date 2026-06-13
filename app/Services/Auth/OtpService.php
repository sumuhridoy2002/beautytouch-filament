<?php

namespace App\Services\Auth;

use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Contracts\Repositories\OtpVerificationRepositoryInterface;
use App\Contracts\Sms\SmsProviderInterface;
use App\DTOs\SendOtpDTO;
use App\DTOs\VerifyOtpDTO;
use App\Enums\CustomerStatus;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class OtpService
{
    private const OTP_LENGTH = 6;

    private const OTP_EXPIRY_MINUTES = 5;

    private const RATE_LIMIT_MAX = 3;

    private const RATE_LIMIT_WINDOW_MINUTES = 15;

    public function __construct(
        private readonly OtpVerificationRepositoryInterface $otpVerificationRepository,
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly SmsProviderInterface $smsProvider,
    ) {}

    public function sendOtp(SendOtpDTO $dto): void
    {
        $recentCount = $this->otpVerificationRepository->countRecentByPhone(
            $dto->phone,
            self::RATE_LIMIT_WINDOW_MINUTES,
        );

        if ($recentCount >= self::RATE_LIMIT_MAX) {
            throw new TooManyRequestsHttpException(
                null,
                'Too many OTP requests. Please try again later.',
            );
        }

        $otp = str_pad((string) random_int(0, 999999), self::OTP_LENGTH, '0', STR_PAD_LEFT);

        $this->otpVerificationRepository->invalidateForPhone($dto->phone);

        $this->otpVerificationRepository->create([
            'phone' => $dto->phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
        ]);

        Log::info('OTP generated', [
            'phone' => $dto->phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES)->toDateTimeString(),
        ]);

        $this->smsProvider->send(
            $dto->phone,
            "Your BeautyTouch verification code is: {$otp}",
        );
    }

    public function verifyOtp(VerifyOtpDTO $dto): Customer
    {
        $verification = $this->otpVerificationRepository->findValid($dto->phone, $dto->otp);

        if ($verification === null) {
            throw new \InvalidArgumentException('Invalid or expired OTP.');
        }

        $verification->update(['verified_at' => now()]);

        $customer = $this->customerRepository->findByPhone($dto->phone);

        if ($customer !== null && $customer->status === CustomerStatus::Blocked) {
            throw new \InvalidArgumentException('This account has been blocked.');
        }

        if ($customer === null) {
            $customer = $this->customerRepository->create([
                'phone' => $dto->phone,
                'status' => CustomerStatus::Active,
            ]);
        }

        return $customer;
    }
}
