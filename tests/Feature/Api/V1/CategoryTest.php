<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;

class CategoryTest extends ApiTestCase
{
    public function test_lists_active_categories_only(): void
    {
        $active = Category::factory()->create(['name' => 'Active Category']);
        Category::factory()->inactive()->create(['name' => 'Inactive Category']);

        $response = $this->getJson('/api/v1/categories');

        $this->assertApiSuccess($response);
        $response->assertJsonStructure([
            'data' => [
                'items',
                'pagination' => ['current_page', 'last_page', 'per_page', 'total'],
            ],
        ]);
        $response->assertJsonPath('data.pagination.total', 1);
        $response->assertJsonPath('data.items.0.slug', $active->slug);
    }

    public function test_show_returns_active_category(): void
    {
        $category = Category::factory()->create();

        $response = $this->getJson("/api/v1/categories/{$category->slug}");

        $this->assertApiSuccess($response);
        $response->assertJsonPath('data.slug', $category->slug);
        $response->assertJsonPath('data.name', $category->name);
    }

    public function test_show_returns_not_found_for_inactive_category(): void
    {
        $category = Category::factory()->inactive()->create();

        $response = $this->getJson("/api/v1/categories/{$category->slug}");

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Category not found.',
        ]);
    }
}
