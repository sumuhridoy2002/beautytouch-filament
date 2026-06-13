<?php

namespace App\DTOs;

use App\Enums\ProductStatus;

readonly class CreateProductDTO
{
    public function __construct(
        public int $categoryId,
        public int $brandId,
        public string $name,
        public string $slug,
        public string $sku,
        public string $regularPrice,
        public ?string $shortDescription = null,
        public ?string $description = null,
        public ?string $salePrice = null,
        public int $stockQuantity = 0,
        public ?string $thumbnail = null,
        public bool $isFeatured = false,
        public bool $showOnHomepage = false,
        public ProductStatus $status = ProductStatus::Draft,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: (int) $data['category_id'],
            brandId: (int) $data['brand_id'],
            name: $data['name'],
            slug: $data['slug'],
            sku: $data['sku'],
            regularPrice: (string) $data['regular_price'],
            shortDescription: $data['short_description'] ?? null,
            description: $data['description'] ?? null,
            salePrice: isset($data['sale_price']) ? (string) $data['sale_price'] : null,
            stockQuantity: (int) ($data['stock_quantity'] ?? 0),
            thumbnail: $data['thumbnail'] ?? null,
            isFeatured: (bool) ($data['is_featured'] ?? false),
            showOnHomepage: (bool) ($data['show_on_homepage'] ?? false),
            status: isset($data['status'])
                ? ($data['status'] instanceof ProductStatus ? $data['status'] : ProductStatus::from($data['status']))
                : ProductStatus::Draft,
        );
    }
}
