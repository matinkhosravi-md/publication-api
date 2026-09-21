<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/11/2021
 * Time: 02:11 PM
 */

namespace App\Traits;


use App\Services\PackageService;
use App\Services\ProductService;

trait GetProductIds
{
    public function getProductIdsFromPackageId($packageId)
    {
        $packageService = app()->make(PackageService::class);
        return $packageService->getProductIds($packageId);
    }

    public function getProductIdForRateFromPackageId($packageId)
    {
        $packageService = app()->make(PackageService::class);
        return $packageService->getProductId($packageId);
    }

    /**
     * @param $productIds
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function getProductsViews($productIds)
    {
        $productService = app()->make(ProductService::class);
        return $productService->getProductsViews($productIds);
    }
}
