<?php

namespace App\Http\Middleware;

use App\Services\ProductService;
use App\Services\UserProductService;
use Closure;
use Illuminate\Http\Request;

class EnsureUserCanCommentOnProduct
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle(Request $request, Closure $next)
    {
        $userProductService = app()->make(UserProductService::class);
        $productService = app()->make(ProductService::class);
        $product = $productService->find($request->input('product_id'));
        if ($userProductService->userHasBuyArray($request) == 0 && $product->is_free ==0 && $product->price !=0 ) {
            return failed('برای ثبت نظر باید این محصول را خریداری نمایید.', 403);
        }
        return $next($request);
    }
}
