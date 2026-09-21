<?php

namespace App\Http\Middleware;

use App\Services\EpisodeService;
use App\Services\ProductService;
use App\Services\UserProductService;
use Closure;
use Illuminate\Http\Request;

class EnsureUserIsBuyingProduct
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle(Request $request, Closure $next)
    {
        $episodeService = app()->make(EpisodeService::class);
        $productService = app()->make(ProductService::class);
        $productId = $episodeService->userHasBuyByEpisodeId($request->input('episode_id'));
        $product = $productService->find($productId[0]);
        $request->merge(['product_id' => $productId]);
        $userProductService = app()->make(UserProductService::class);
        if ( $userProductService->userHasBuyArray($request) == 0 && $product->is_free == 0 && $product->price != 0) {
            $request->merge(['is_buying' => 0]);
        } else {
            $request->merge(['is_buying' => 1]);
        }
        return $next($request);
    }
}
