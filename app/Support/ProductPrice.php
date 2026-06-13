<?php

namespace App\Support;

use App\Models\Product;

class ProductPrice
{
    public static function effective(Product $product): string
    {
        if ($product->sale_price !== null && (float) $product->sale_price > 0) {
            return (string) $product->sale_price;
        }

        return (string) $product->regular_price;
    }
}
