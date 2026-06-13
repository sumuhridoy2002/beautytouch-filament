<?php

namespace Database\Factories;

use App\Enums\BannerStatus;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    protected $model = Banner::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'image' => 'banners/'.fake()->uuid().'.jpg',
            'link' => fake()->optional()->url(),
            'sort_order' => fake()->numberBetween(0, 10),
            'status' => BannerStatus::Active,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BannerStatus::Inactive,
        ]);
    }
}
