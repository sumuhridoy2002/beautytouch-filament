<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Cart */
class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->whenLoaded('items');

        return [
            'id' => $this->id,
            'items' => CartItemResource::collection($items),
            'items_count' => $this->when(
                $this->relationLoaded('items'),
                fn () => $this->items->sum('quantity'),
            ),
            'subtotal' => $this->when(
                $this->relationLoaded('items'),
                fn () => $this->items->sum(
                    fn ($item) => bcmul((string) $item->price_snapshot, (string) $item->quantity, 2)
                ),
            ),
        ];
    }
}
