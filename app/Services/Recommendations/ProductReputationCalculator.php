<?php

namespace App\Services\Recommendations;

use App\Models\Product;

class ProductReputationCalculator
{
    /**
     * @return array{reputation: float, rating_count: int}
     */
    public function calculate(Product $product): array
    {
        $ratings = $product->relationLoaded('ratings') ? $product->ratings : $product->ratings()->get();
        $count = $ratings->count();

        return [
            'reputation' => $count > 0 ? round((float) $ratings->avg('rate'), 6) : 0.0,
            'rating_count' => $count,
        ];
    }
}