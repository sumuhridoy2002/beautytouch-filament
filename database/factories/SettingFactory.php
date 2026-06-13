<?php

namespace Database\Factories;

use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'value' => fake()->word(),
        ];
    }

    public function forKey(SettingKey $key, ?string $value = null): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => $key->value,
            'value' => $value ?? fake()->word(),
        ]);
    }
}
