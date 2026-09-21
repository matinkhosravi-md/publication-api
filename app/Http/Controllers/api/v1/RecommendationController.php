<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\product\RecommendedProductsRequest;
use App\Services\Recommendations\ProductRecommendationService;
use App\Services\Recommendations\RecommendationServiceException;

class RecommendationController extends Controller
{
    /** @var ProductRecommendationService */
    private $recommendationService;

    public function __construct(ProductRecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function index(RecommendedProductsRequest $request)
    {
        try {
            return success(
                'Recommended products successfully shown',
                $this->recommendationService->recommend($request->user(), $request->limit())
            );
        } catch (RecommendationServiceException $exception) {
            return failed($exception->getMessage(), 503);
        }
    }
}