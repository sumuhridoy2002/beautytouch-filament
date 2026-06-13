<?php

namespace Tests\Feature\Api\V1;

use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\ProductPrice;

class ProductTest extends ApiTestCase
{
    public function test_lists_active_products_only(): void
    {
        $active = Product::factory()->create(['name' => 'Active Serum']);
        Product::factory()->inactive()->create(['name' => 'Inactive Cream']);

        $response = $this->getJson('/api/v1/products');

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.slug', $active->slug);
    }

    public function test_search_finds_products_by_name(): void
    {
        Product::factory()->create(['name' => 'Vitamin C Serum']);
        Product::factory()->create(['name' => 'Moisturizing Lotion']);

        $response = $this->getJson('/api/v1/products/search?q=Vitamin');

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.name', 'Vitamin C Serum');
    }

    public function test_show_returns_active_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->getJson("/api/v1/products/{$product->slug}");

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.slug', $product->slug);
        $response->assertJsonPath('data.status', ProductStatus::Active->value);
    }

    public function test_show_returns_not_found_for_inactive_product(): void
    {
        $product = Product::factory()->inactive()->create();

        $response = $this->getJson("/api/v1/products/{$product->slug}");

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Product not found.',
        ]);
    }

    public function test_filters_by_category_brand_and_featured(): void
    {
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();
        $otherCategory = Category::factory()->create();

        $match = Product::factory()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'is_featured' => true,
            'name' => 'Featured Match',
        ]);

        Product::factory()->create([
            'category_id' => $otherCategory->id,
            'brand_id' => $brand->id,
            'is_featured' => false,
            'name' => 'Non Featured',
        ]);

        $response = $this->getJson('/api/v1/products?'.http_build_query([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'is_featured' => 1,
        ]));

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.slug', $match->slug);
    }

    public function test_effective_price_uses_sale_price_when_set(): void
    {
        $product = Product::factory()->create([
            'regular_price' => '100.00',
            'sale_price' => '79.99',
        ]);

        $response = $this->getJson("/api/v1/products/{$product->slug}");

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.effective_price', ProductPrice::effective($product));
    }
}
