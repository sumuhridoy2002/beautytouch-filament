<?php

namespace App\Services\Catalog;

use App\Contracts\Repositories\ProductImageRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\DTOs\CreateProductDTO;
use App\DTOs\UpdateProductDTO;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly ProductImageRepositoryInterface $productImageRepository,
        private readonly SlugGenerator $slugGenerator,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->paginate($filters, $perPage);
    }

    public function findById(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->productRepository->findBySlug($slug);
    }

    public function findActiveBySlug(string $slug): ?Product
    {
        $product = $this->productRepository->findBySlug($slug);

        if ($product === null || $product->status !== ProductStatus::Active) {
            return null;
        }

        return $product;
    }

    public function paginateActive(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['status'] = ProductStatus::Active;

        return $this->paginate($filters, $perPage);
    }

    public function create(CreateProductDTO $dto, array $images = []): Product
    {
        $this->assertSkuIsUnique($dto->sku);

        $slug = $this->generateUniqueSlug($dto->name);

        return DB::transaction(function () use ($dto, $slug, $images): Product {
            $product = $this->productRepository->create([
                'category_id' => $dto->categoryId,
                'brand_id' => $dto->brandId,
                'name' => $dto->name,
                'slug' => $slug,
                'sku' => $dto->sku,
                'short_description' => $dto->shortDescription,
                'description' => $dto->description,
                'regular_price' => $dto->regularPrice,
                'sale_price' => $dto->salePrice,
                'stock_quantity' => $dto->stockQuantity,
                'thumbnail' => $dto->thumbnail,
                'is_featured' => $dto->isFeatured,
                'show_on_homepage' => $dto->showOnHomepage,
                'status' => $dto->status,
            ]);

            if ($images !== []) {
                $this->productImageRepository->syncForProduct($product->id, $images);
                $product = $this->productRepository->findById($product->id);
            }

            return $product;
        });
    }

    public function update(int $id, UpdateProductDTO $dto, ?array $images = null): ?Product
    {
        $product = $this->productRepository->findById($id);

        if ($product === null) {
            return null;
        }

        if ($dto->sku !== null) {
            $this->assertSkuIsUnique($dto->sku, $id);
        }

        $data = array_filter([
            'category_id' => $dto->categoryId,
            'brand_id' => $dto->brandId,
            'name' => $dto->name,
            'sku' => $dto->sku,
            'short_description' => $dto->shortDescription,
            'description' => $dto->description,
            'regular_price' => $dto->regularPrice,
            'sale_price' => $dto->salePrice,
            'stock_quantity' => $dto->stockQuantity,
            'thumbnail' => $dto->thumbnail,
            'is_featured' => $dto->isFeatured,
            'show_on_homepage' => $dto->showOnHomepage,
            'status' => $dto->status,
        ], fn ($value) => $value !== null);

        if ($dto->slug !== null) {
            $data['slug'] = $this->generateUniqueSlug($dto->slug, $id);
        } elseif ($dto->name !== null) {
            $data['slug'] = $this->generateUniqueSlug($dto->name, $id);
        }

        return DB::transaction(function () use ($id, $data, $images): ?Product {
            $product = $data !== []
                ? $this->productRepository->update($id, $data)
                : $this->productRepository->findById($id);

            if ($product === null) {
                return null;
            }

            if ($images !== null) {
                $this->productImageRepository->syncForProduct($product->id, $images);
                $product = $this->productRepository->findById($product->id);
            }

            return $product;
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $this->productImageRepository->deleteByProduct($id);

            return $this->productRepository->delete($id);
        });
    }

    public function getEffectivePrice(Product $product): string
    {
        return $product->sale_price !== null
            ? (string) $product->sale_price
            : (string) $product->regular_price;
    }

    private function generateUniqueSlug(string $value, ?int $excludeId = null): string
    {
        return $this->slugGenerator->generate(
            $value,
            fn (string $slug): bool => ($existing = $this->productRepository->findBySlug($slug)) !== null
                && $existing->id !== $excludeId,
        );
    }

    private function assertSkuIsUnique(string $sku, ?int $excludeId = null): void
    {
        $existing = $this->productRepository->findBySku($sku);

        if ($existing !== null && $existing->id !== $excludeId) {
            throw new InvalidArgumentException("SKU [{$sku}] is already in use.");
        }
    }
}
