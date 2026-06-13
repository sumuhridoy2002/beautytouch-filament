<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $regularPrice = fake()->randomFloat(2, 10, 500);

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####??')),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'regular_price' => $regularPrice,
            'sale_price' => null,
            'stock_quantity' => fake()->numberBetween(1, 100),
            'thumbnail' => null,
            'is_featured' => false,
            'show_on_homepage' => false,
            'status' => ProductStatus::Active,
        ];
    }

    public function onSale(): static
    {
        return $this->state(function (array $attributes) {
            $regularPrice = (float) $attributes['regular_price'];

            return [
                'sale_price' => round($regularPrice * 0.8, 2),
            ];
        });
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
            'status' => ProductStatus::OutOfStock,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProductStatus::Inactive,
        ]);
    }
}
