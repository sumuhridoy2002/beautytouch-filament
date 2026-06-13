<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\OrderItem */
class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_name_snapshot' => $this->product_name_snapshot,
            'product_sku_snapshot' => $this->product_sku_snapshot,
            'price_snapshot' => $this->price_snapshot,
            'quantity' => $this->quantity,
            'subtotal' => $this->subtotal,
            'product' => ProductResource::make($this->whenLoaded('product')),
        ];
    }
}
