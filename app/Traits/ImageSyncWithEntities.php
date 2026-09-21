<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/11/2021
 * Time: 03:06 PM
 */

namespace App\Traits;


use App\Services\PackageService;
use App\Services\ProductService;
use App\Services\PublisherService;

trait ImageSyncWithEntities
{
    public function syncPublisher($imageIds, $publisherId)
    {
        $publisherService = app()->make(PublisherService::class);
       return $publisherService->syncImage($imageIds, $publisherId);
    }

    public function syncProduct($imageIds, $productId)
    {
        $publisherService = app()->make(ProductService::class);
        return $publisherService->syncImage($imageIds, $productId);
    }

    public function syncPackage($imageIds, $packageId)
    {
        $publisherService = app()->make(PackageService::class);
        return $publisherService->syncImage($imageIds, $packageId);
    }

}