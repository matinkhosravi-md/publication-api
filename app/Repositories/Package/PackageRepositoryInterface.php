<?php

namespace App\Repositories\Package;

use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorAlias;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface PackageRepositoryInterface
{
    /**
     * @param Request $request
     * @param $type
     * @return mixed
     */
    public function readAll(Request $request, $type);

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;


    /**
     * @param int $id
     * @param $windowsPlayerStatus
     * @return mixed
     */
    public function price(int $id , $windowsPlayerStatus);

    /**
     * @param string $key
     * @param string $type
     * @return array
     */
    public function search(string $key, string $type):array;


    /**
     * @param Request $request
     * @return LengthAwarePaginatorAlias
     */
    public function readAllHomePage(Request $request): LengthAwarePaginatorAlias;

    /**
     * @param $imageIds
     * @param $packageId
     * @return mixed
     */
    public function syncImage($imageIds, $packageId);

    /**
     * @param array $packageId
     * @return mixed
     */
    public function getProductIdsByPackagesId(array $packageId);

    /**
     * @param $attributes
     * @param $tags
     * @param $products
     * @return mixed
     */
    public function createWithRelations($attributes, $tags,$products);

    /**
     * @param $packageId
     * @param $attributes
     * @param $tags
     * @param $products
     * @return mixed
     */
    public function updateWithRelations($packageId,$attributes, $tags,$products);

    /**
     * @param $id
     * @return mixed
     */
    public function hasBookmarkForThisUser($id);

    /**
     * @param $id
     * @return mixed
     */
    public function incrementView($id);

    /**
     * @param $packageId
     * @return mixed
     */
    public function getProductId($packageId);

    /**
     * @param $packageId
     * @return mixed
     */
    public function checkPackageWindowsPlayer($packageId);
}
