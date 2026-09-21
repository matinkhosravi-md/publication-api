<?php

namespace App\Services\Recommendations;

class WeightedVectorCalculator
{
    /**
     * Calculate a token-count-weighted average of equal-dimension vectors.
     *
     * @param array<int, array{vector: array, token_count: int}> $vectors
     * @return array<int, float>
     */
    public function average(array $vectors): array
    {
        if (!$vectors) {
            return [];
        }

        $dimension = count($vectors[0]['vector']);
        if ($dimension === 0) {
            return [];
        }

        $weighted = array_fill(0, $dimension, 0.0);
        $totalWeight = 0;
        foreach ($vectors as $item) {
            $vector = $item['vector'];
            $weight = max(0, (int) $item['token_count']);
            if (count($vector) !== $dimension || $weight === 0) {
                continue;
            }

            foreach ($vector as $index => $value) {
                $weighted[$index] += (float) $value * $weight;
            }
            $totalWeight += $weight;
        }

        if ($totalWeight === 0) {
            return [];
        }

        return array_map(function ($value) use ($totalWeight) {
            return $value / $totalWeight;
        }, $weighted);
    }
}