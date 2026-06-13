<?php

namespace Tests\Feature\Api\V1;

use App\Enums\SettingKey;
use App\Models\Setting;
use Database\Seeders\SettingSeeder;

class SettingTest extends ApiTestCase
{
    public function test_returns_public_settings(): void
    {
        $this->seed(SettingSeeder::class);

        $response = $this->getJson('/api/v1/settings');

        $this->assertApiSuccess($response);

        $keys = collect($response->json('data'))->pluck('key')->all();
        $expectedKeys = collect(SettingKey::cases())
            ->filter(fn (SettingKey $key): bool => $key->isPublic())
            ->map(fn (SettingKey $key): string => $key->value)
            ->all();

        foreach ($expectedKeys as $key) {
            $this->assertContains($key, $keys);
        }

        $response->assertJsonFragment([
            'key' => SettingKey::SiteName->value,
            'value' => 'BeautyTouch',
        ]);
    }

    public function test_excludes_non_public_settings(): void
    {
        Setting::factory()->create([
            'key' => 'internal_secret',
            'value' => 'hidden',
        ]);

        Setting::factory()->forKey(SettingKey::SiteName, 'BeautyTouch')->create();

        $response = $this->getJson('/api/v1/settings');

        $this->assertApiSuccess($response);

        $keys = collect($response->json('data'))->pluck('key')->all();
        $this->assertNotContains('internal_secret', $keys);
    }
}
