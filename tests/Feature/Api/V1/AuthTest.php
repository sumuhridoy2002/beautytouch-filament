<?php

namespace Tests\Feature\Api\V1;

use App\Models\Customer;
use App\Models\OtpVerification;

class AuthTest extends ApiTestCase
{
    private const PHONE = '+8801711111111';

    public function test_send_otp_creates_verification_record(): void
    {
        $response = $this->postJson('/api/v1/auth/send-otp', [
            'phone' => self::PHONE,
        ]);

        $this->assertApiSuccess($response);
        $response->assertJsonPath('message', 'OTP sent successfully.');

        $this->assertDatabaseHas('otp_verifications', [
            'phone' => self::PHONE,
        ]);
    }

    public function test_verify_otp_returns_token_and_customer(): void
    {
        $this->postJson('/api/v1/auth/send-otp', ['phone' => self::PHONE]);

        $otp = OtpVerification::query()
            ->where('phone', self::PHONE)
            ->latest()
            ->value('otp');

        $response = $this->postJson('/api/v1/auth/verify-otp', [
            'phone' => self::PHONE,
            'otp' => $otp,
        ]);

        $this->assertApiSuccess($response);
        $response->assertJsonPath('message', 'Login successful.');
        $response->assertJsonStructure([
            'data' => [
                'customer' => ['id', 'phone', 'status'],
                'token',
            ],
        ]);
    }

    public function test_me_returns_authenticated_customer(): void
    {
        $customer = Customer::factory()->create(['phone' => self::PHONE]);

        $response = $this->actingAsCustomer($customer)
            ->getJson('/api/v1/auth/me');

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.id', $customer->id);
        $response->assertJsonPath('data.phone', self::PHONE);
    }

    public function test_logout_revokes_token(): void
    {
        $customer = Customer::factory()->create();
        $token = $customer->createToken('customer-api')->plainTextToken;

        $response = $this->withToken($token)
            ->postJson('/api/v1/auth/logout');

        $this->assertApiSuccess($response);
        $response->assertJsonPath('message', 'Logged out successfully.');

        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertStatus(401);
    }

    public function test_send_otp_is_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            OtpVerification::query()->create([
                'phone' => self::PHONE,
                'otp' => str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                'expires_at' => now()->addMinutes(5),
            ]);
        }

        $response = $this->postJson('/api/v1/auth/send-otp', ['phone' => self::PHONE]);

        $response->assertStatus(429);
        $response->assertJson([
            'success' => false,
            'message' => 'Too many OTP requests. Please try again later.',
        ]);
    }
}
