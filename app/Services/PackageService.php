<?php

namespace App\Services;

use App\Models\Package;
use App\Repositories\Package\PackageRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isEmpty;

class PackageService extends BaseService
{
    /**
     * PackageService constructor.
     *
     * @param PackageRepositoryInterface $repository
     */
    public function __construct(PackageRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @param string $type
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request,string $type)
    {
        return $this->repository->readAll($request,$type);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->repository->show($id);
    }


    /**
     * @param int $id
     * @param $windowsPlayerStatus
     * @return mixed
     */
    public function price(int $id , $windowsPlayerStatus)
    {
        return $this->repository->price($id , $windowsPlayerStatus);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key, string $type)
    {
        return $this->repository->search($key, $type);
    }

    /**
     * @param $packageId
     * @return mixed
     */
    public function getProductIds($packageId)
    {
        return $this->repository->getProductIds($packageId);
    }

    /**
     * @param $packageId
     * @return mixed
     */
    public function getProductId($packageId)
    {
        return $this->repository->getProductId($packageId);
    }
    /**
     * @param $packageId
     * @return mixed
     */
    public function getProductIdsByPackagesId($packageId)
    {
        return $this->repository->getProductIdsByPackagesId($packageId);
    }

    /**
     * @param $imageIds
     * @param $packageId
     * @return mixed
     */
    public function syncImage($imageIds, $packageId)
    {
        return $this->repository->syncImage($imageIds, $packageId);
    }

    /**
     * @param $attributes
     * @param $tags
     * @param $products
     * @return mixed
     */
    public function createWithRelations($attributes, $tags,$products)
    {
        return $this->repository->createWithRelations($attributes,$tags,$products);
    }

    /**
     * @param $packageId
     * @param $attribute
     * @param $tags
     * @param $products
     * @return mixed
     */
    public function updateWithRelations($packageId, $attribute, $tags, $products)
    {
       return $this->repository->updateWithRelations($packageId,$attribute,$tags,$products);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function hasBookmarkForThisUser($id)
    {
        return $this->repository->hasBookmarkForThisUser($id);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function incrementView($id)
    {
        return $this->repository->incrementView($id);
    }

    public function checkPackageWindowsPlayer($packageId)
    {
        return $this->repository->checkPackageWindowsPlayer($packageId);
    }
}
