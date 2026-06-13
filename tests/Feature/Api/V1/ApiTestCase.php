<?php

namespace Tests\Feature\Api\V1;

use App\Enums\ProductStatus;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    protected function actingAsCustomer(Customer $customer): static
    {
        $token = $customer->createToken('customer-api')->plainTextToken;

        return $this->withToken($token);
    }

    protected function createProductWithStock(int $stock, array $attributes = []): Product
    {
        return Product::factory()->create(array_merge([
            'stock_quantity' => $stock,
            'status' => ProductStatus::Active,
        ], $attributes));
    }

    protected function assertApiSuccess(TestResponse $response, int $status = 200): void
    {
        $response
            ->assertStatus($status)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
            ])
            ->assertJson([
                'success' => true,
            ]);
    }
}
