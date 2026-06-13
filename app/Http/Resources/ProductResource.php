<?php

namespace App\Http\Resources;

use App\Support\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Product */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'brand' => BrandResource::make($this->whenLoaded('brand')),
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'description' => $this->when($request->routeIs('*.products.show'), $this->description),
            'regular_price' => $this->regular_price,
            'sale_price' => $this->sale_price,
            'effective_price' => ProductPrice::effective($this->resource),
            'stock_quantity' => $this->stock_quantity,
            'thumbnail' => $this->thumbnail,
            'is_featured' => $this->is_featured,
            'show_on_homepage' => $this->show_on_homepage,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
        ];
    }
}
