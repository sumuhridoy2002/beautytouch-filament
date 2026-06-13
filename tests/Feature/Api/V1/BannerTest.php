<?php

namespace Tests\Feature\Api\V1;

use App\Models\Banner;

class BannerTest extends ApiTestCase
{
    public function test_lists_active_banners_only(): void
    {
        $active = Banner::factory()->create(['title' => 'Summer Sale']);
        Banner::factory()->inactive()->create(['title' => 'Hidden Banner']);

        $response = $this->getJson('/api/v1/banners');

        $this->assertApiSuccess($response);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.title', $active->title);
    }
}
