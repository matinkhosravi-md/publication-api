<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 6/6/2021
 * Time: 6:07 PM
 */

namespace App\Traits;


use App\Services\PackageService;
use App\Services\ProductService;

trait CheckForTransfer
{
    public static function checkProducts(array $productId)
    {
        $productService = app()->make(ProductService::class);
        return $productService->checkProductIsBook($productId);
    }

    public function findProductId(array $packageId)
    {
        $packageService = app()->make(PackageService::class);
        return $packageService->getProductIdsByPackagesId($packageId);
    }

}
