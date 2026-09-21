<?php

namespace Tests\Unit\Recommendations;

use App\Http\Requests\product\RecommendedProductsRequest;
use PHPUnit\Framework\TestCase;

class RecommendedProductsRequestTest extends TestCase
{
    public function test_default_limit_is_five(): void
    {
        $request = RecommendedProductsRequest::create('/api/v1/product/recommendations', 'GET');

        $this->assertSame(5, $request->limit());
    }
}