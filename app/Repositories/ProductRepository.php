<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ProductRepository implements ProductRepositoryInterface
{
    /** @var list<string> */
    private array $defaultWith = ['category', 'brand', 'images'];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->applyFilters(Product::query()->with($this->defaultWith), $filters)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::query()
            ->with($this->defaultWith)
            ->where('slug', $slug)
            ->first();
    }

    public function findBySku(string $sku): ?Product
    {
        return Product::query()
            ->with($this->defaultWith)
            ->where('sku', $sku)
            ->first();
    }

    public function search(string $query, array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 15);

        $builder = Product::query()
            ->with($this->defaultWith)
            ->where(function (Builder $builder) use ($query): void {
                $builder->where('name', 'like', "%{$query}%")
                    ->orWhere('sku', 'like', "%{$query}%");
            });

        return $this->applyFilters($builder, $filters)
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Product
    {
        return Product::query()
            ->with($this->defaultWith)
            ->find($id);
    }

    public function create(array $data): Product
    {
        $product = Product::query()->create($data);

        return $product->load($this->defaultWith);
    }

    public function update(int $id, array $data): ?Product
    {
        $product = $this->findById($id);

        if ($product === null) {
            return null;
        }

        $product->update($data);

        return $product->fresh($this->defaultWith);
    }

    public function delete(int $id): bool
    {
        $product = Product::query()->find($id);

        if ($product === null) {
            return false;
        }

        return (bool) $product->delete();
    }

    public function decrementStock(int $id, int $quantity): bool
    {
        $product = Product::query()->find($id);

        if ($product === null) {
            return false;
        }

        $newStock = $product->stock_quantity - $quantity;

        if ($newStock < 0) {
            return false;
        }

        $updateData = ['stock_quantity' => $newStock];

        if ($newStock === 0) {
            $updateData['status'] = ProductStatus::OutOfStock;
        }

        return $product->update($updateData);
    }

    public function updateStatus(int $id, ProductStatus $status): ?Product
    {
        $product = $this->findById($id);

        if ($product === null) {
            return null;
        }

        $product->update(['status' => $status]);

        return $product->fresh($this->defaultWith);
    }

    private function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $status = $filters['status'] instanceof ProductStatus
                ? $filters['status']
                : ProductStatus::from($filters['status']);

            $query->where('status', $status);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['brand_id'])) {
            $query->where('brand_id', (int) $filters['brand_id']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', (bool) $filters['is_featured']);
        }

        if (isset($filters['show_on_homepage'])) {
            $query->where('show_on_homepage', (bool) $filters['show_on_homepage']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
