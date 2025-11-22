<?php

namespace App\Services;

use App\Models\Product;

class RatingService
{
    public static function recalcForProduct(Product $product)
    {
        $avg = $product->reviews()->where('status','approved')->avg('rating');
        return round($avg ?? 0, 2);
    }
}
