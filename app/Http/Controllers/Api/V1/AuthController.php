<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\SendOtpDTO;
use App\DTOs\VerifyOtpDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\SendOtpRequest;
use App\Http\Requests\Api\V1\Auth\VerifyOtpRequest;
use App\Http\Resources\CustomerResource;
use App\Http\Responses\ApiResponse;
use App\Models\Customer;
use App\Services\Auth\CustomerAuthService;
use App\Services\Auth\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly OtpService $otpService,
        private readonly CustomerAuthService $customerAuthService,
    ) {}

    public function sendOtp(SendOtpRequest $request): JsonResponse
    {
        $this->otpService->sendOtp(SendOtpDTO::fromArray($request->validated()));

        return ApiResponse::success(null, 'OTP sent successfully.');
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        $customer = $this->otpService->verifyOtp(VerifyOtpDTO::fromArray($request->validated()));
        $token = $customer->createToken('customer-api')->plainTextToken;

        return ApiResponse::success([
            'customer' => new CustomerResource($customer),
            'token' => $token,
        ], 'Login successful.');
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        $this->customerAuthService->logout($customer);

        return ApiResponse::success(null, 'Logged out successfully.');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user();

        return ApiResponse::success(
            new CustomerResource($this->customerAuthService->getProfile($customer)),
        );
    }
}
