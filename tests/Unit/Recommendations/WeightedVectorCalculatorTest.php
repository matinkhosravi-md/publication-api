<?php

namespace Tests\Unit\Recommendations;

use App\Services\Recommendations\WeightedVectorCalculator;
use PHPUnit\Framework\TestCase;

class WeightedVectorCalculatorTest extends TestCase
{
    public function test_it_uses_token_count_as_the_vector_weight(): void
    {
        $result = (new WeightedVectorCalculator())->average([
            ['vector' => [1, 0], 'token_count' => 1],
            ['vector' => [0, 1], 'token_count' => 3],
        ]);

        $this->assertEquals([0.25, 0.75], $result);
    }

    public function test_it_ignores_invalid_dimensions_and_zero_weights(): void
    {
        $result = (new WeightedVectorCalculator())->average([
            ['vector' => [1, 0], 'token_count' => 2],
            ['vector' => [1], 'token_count' => 10],
            ['vector' => [0, 1], 'token_count' => 0],
        ]);

        $this->assertEquals([1.0, 0.0], $result);
        $this->assertSame([], (new WeightedVectorCalculator())->average([
            ['vector' => [1], 'token_count' => 0],
        ]));
    }
}