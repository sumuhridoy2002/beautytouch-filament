<?php

namespace Tests\Feature\Api\V1;

use App\Models\Brand;

class BrandTest extends ApiTestCase
{
    public function test_lists_active_brands_only(): void
    {
        $active = Brand::factory()->create(['name' => 'Active Brand']);
        Brand::factory()->inactive()->create(['name' => 'Inactive Brand']);

        $response = $this->getJson('/api/v1/brands');

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.slug', $active->slug);
    }

    public function test_show_returns_active_brand(): void
    {
        $brand = Brand::factory()->create();

        $response = $this->getJson("/api/v1/brands/{$brand->slug}");

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.slug', $brand->slug);
        $response->assertJsonPath('data.name', $brand->name);
    }

    public function test_show_returns_not_found_for_inactive_brand(): void
    {
        $brand = Brand::factory()->inactive()->create();

        $response = $this->getJson("/api/v1/brands/{$brand->slug}");

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Brand not found.',
        ]);
    }
}
