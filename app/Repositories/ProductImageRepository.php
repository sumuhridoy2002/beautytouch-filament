<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductImageRepositoryInterface;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProductImageRepository implements ProductImageRepositoryInterface
{
    public function syncForProduct(int $productId, array $images): Collection
    {
        return DB::transaction(function () use ($productId, $images): Collection {
            ProductImage::query()
                ->where('product_id', $productId)
                ->delete();

            $createdImages = collect();

            foreach ($images as $index => $image) {
                $createdImages->push(
                    ProductImage::query()->create([
                        'product_id' => $productId,
                        'image' => is_array($image) ? $image['image'] : $image,
                        'sort_order' => is_array($image)
                            ? ($image['sort_order'] ?? $index)
                            : $index,
                    ])
                );
            }

            return $createdImages;
        });
    }

    public function deleteByProduct(int $productId): bool
    {
        return ProductImage::query()
            ->where('product_id', $productId)
            ->delete() > 0;
    }
}
