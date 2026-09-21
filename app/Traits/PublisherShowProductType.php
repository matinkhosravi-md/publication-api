<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 01/11/2021
 * Time: 12:07 PM
 */

namespace App\Traits;


use App\Services\ProductService;

trait PublisherShowProductType
{
    public  function productType(){
        $productService = app()->make(ProductService::class);
        return  $productService->types();
    }
    public function showByPublisherId($inputs,$categoriesId)
    {
        $productService = app()->make(ProductService::class);
        return  $productService->showByPublisherId($inputs,$categoriesId);
    }

}