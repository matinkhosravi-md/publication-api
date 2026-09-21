<?php

namespace Tests\Feature;

use App\Http\Controllers\api\v1\RecommendationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RecommendationRouteTest extends TestCase
{
    public function test_recommendation_endpoint_is_a_get_route_protected_by_api_authentication(): void
    {
        $route = Route::getRoutes()->match(Request::create('/api/v1/product/recommendations', 'GET'));

        $this->assertSame(RecommendationController::class . '@index', $route->getActionName());
        $this->assertContains('GET', $route->methods());
        $this->assertContains('auth:api', $route->gatherMiddleware());
    }
}