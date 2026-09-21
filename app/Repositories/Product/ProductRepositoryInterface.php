<?php

namespace App\Repositories\Product;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface ProductRepositoryInterface
{
    /**
     * @param array $attributes
     * @param array $categories
     * @param array $creators
     * @param array $tags
     * @param array $images
     * @return Model
     */
    public function createWithRelations(array $attributes, array $categories, array $creators, array $tags,array $images): Model;

    /**
     * @param int $productId
     * @return mixed
     */
    public function findApprovedComments(int $productId);


    /**
     * @param int $id
     * @param $windowsPlayerStatus
     * @return mixed
     */
    public function price(int $id , $windowsPlayerStatus);

    /**
     * @param Request $request
     * @param $type
     * @return mixed
     */
    public function readAll(Request $request,$type);

    /**
     * @param Request $request
     * @param $type
     * @return mixed
     */
    public function readSeller(Request $request);

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;

    /**
     * @param int $id
     * @return array|string[]
     */
    public function getProductsByList(array $ids): array;

    /**
     * @param array $productId
     * @return mixed
     */
    public function checkProductIsBook(array $productId);

    /**
     * @param int $id
     * @param $type
     * @return LengthAwarePaginator
     */
    public function filterByCategory(int $id, $type): LengthAwarePaginator;


    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key, string $type, string $searchIn = 'all');

    /**
     * @param int $product_id
     * @return mixed
     */
    public function checkIsUsedCreditCode(int $product_id);

    /**
     * @param $id
     * @return mixed
     */
    public function similarProduct($id);

    /**
     * @param $id
     * @return mixed
     */
    public function recommendedProduct($id);

    /**
     * @param $id
     * @return mixed
     */
    public function hasBookmarkForThisUser($id);

    /**
     * @param int $id
     * @param array $attributes
     * @param array $creators
     * @param array $tags
     * @param array $categories
     * @param array $images
     * @return mixed
     */
    public function updateWithRelations(int $id, array $attributes, array $creators, array $tags, array $categories, array $images);

    /**
     * @param $imageIds
     * @param $productId
     * @return mixed
     */
    public function syncImage($imageIds, $productId);

    /**
     * @param $id
     * @return mixed
     */
    public function incrementView($id);

    /**
     * @param Request $request
     * @return mixed
     */
    public function getAll(Request $request);


    /**
     * @param Request $request
     * @return mixed
     */
    public function getDashboardInformation(Request $request);


    /**
     * @param $productId
     * @return mixed
     */
    public function checkProductWindowsPlayer($productId);

    /**
     * @param array $productIds
     * @return mixed
     */
    public function getWindowsPlayerCourse(array $productIds);


    /**
     * @param Request $request
     * @return mixed
     */
    public function mostSaleInformation(Request $request);

    /**
     * @param Request $request
     * @return mixed
     */
    public function getViewsInformation(Request $request);

    /**
     * @param $productId
     * @return mixed
     */
    public function checkUserHasThisProduct($productId);

    /**
     * @param $productIds
     * @return mixed
     */
    public function getProductsViews($productIds);

    public function getVipProductIds();

}
