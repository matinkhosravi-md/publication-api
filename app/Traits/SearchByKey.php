<?php


namespace App\Traits;


use App\Services\CategoryService;
use App\Services\CourseService;
use App\Services\CreatorService;
use App\Services\PackageService;
use App\Services\ProductService;
use App\Services\PublisherService;
use App\Services\TagService;
use Illuminate\Contracts\Container\BindingResolutionException;


trait SearchByKey
{
    /**
     * @param string $key
     * @param string $type
     * @return mixed
     * @throws BindingResolutionException
     */
    public static function searchProduct(string $key , string $type, string $searchIn = 'all')
    {
        $productService = app()->make(ProductService::class);
        return $productService->search($key , $type, $searchIn);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     * @throws BindingResolutionException
     */
    public static function searchPackage(string $key, string $type)
    {
        $packageService = app()->make(PackageService::class);
        return $packageService->search($key , $type);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     * @throws BindingResolutionException
     */
    public static function searchCategory(string $key , string $type)
    {
        $categoryService = app()->make(CategoryService::class);
        return $categoryService->search($key , $type);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     * @throws BindingResolutionException
     */
    public static function searchCreator(string $key , string $type)
    {
        $creatorService = app()->make(CreatorService::class);
        return $creatorService->search($key , $type);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     * @throws BindingResolutionException
     */
    public static function searchPublisher(string $key , string $type)
    {
        $publisherService = app()->make(PublisherService::class);
        return $publisherService->search($key , $type);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     * @throws BindingResolutionException
     */
    public static function searchTag(string $key , string $type)
    {
        $tagService = app()->make(TagService::class);
        return $tagService->search($key , $type);
    }

}
