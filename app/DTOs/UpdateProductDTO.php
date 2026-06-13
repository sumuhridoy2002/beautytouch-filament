<?php

namespace App\DTOs;

use App\Enums\ProductStatus;

readonly class UpdateProductDTO
{
    public function __construct(
        public ?int $categoryId = null,
        public ?int $brandId = null,
        public ?string $name = null,
        public ?string $slug = null,
        public ?string $sku = null,
        public ?string $shortDescription = null,
        public ?string $description = null,
        public ?string $regularPrice = null,
        public ?string $salePrice = null,
        public ?int $stockQuantity = null,
        public ?string $thumbnail = null,
        public ?bool $isFeatured = null,
        public ?bool $showOnHomepage = null,
        public ?ProductStatus $status = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: isset($data['category_id']) ? (int) $data['category_id'] : null,
            brandId: isset($data['brand_id']) ? (int) $data['brand_id'] : null,
            name: $data['name'] ?? null,
            slug: $data['slug'] ?? null,
            sku: $data['sku'] ?? null,
            shortDescription: array_key_exists('short_description', $data) ? $data['short_description'] : null,
            description: array_key_exists('description', $data) ? $data['description'] : null,
            regularPrice: isset($data['regular_price']) ? (string) $data['regular_price'] : null,
            salePrice: array_key_exists('sale_price', $data) ? ($data['sale_price'] !== null ? (string) $data['sale_price'] : null) : null,
            stockQuantity: isset($data['stock_quantity']) ? (int) $data['stock_quantity'] : null,
            thumbnail: array_key_exists('thumbnail', $data) ? $data['thumbnail'] : null,
            isFeatured: isset($data['is_featured']) ? (bool) $data['is_featured'] : null,
            showOnHomepage: isset($data['show_on_homepage']) ? (bool) $data['show_on_homepage'] : null,
            status: isset($data['status'])
                ? ($data['status'] instanceof ProductStatus ? $data['status'] : ProductStatus::from($data['status']))
                : null,
        );
    }
}
