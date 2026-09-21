<?php

namespace App\Traits;


use App\Services\ProductService;
use App\Services\TagService;

trait trendForSearch
{
    /**
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public  function trendTag()
    {
        $tagService = app()->make(TagService::class);
        return $tagService->showTrend();
    }

    /**
     * @param int $id
     * @param $type
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function searchProductByTrend(int $id,$type)
    {
        $productService = app()->make(TagService::class);
        return $productService->searchProductByTrend($id,$type);
    }
}
