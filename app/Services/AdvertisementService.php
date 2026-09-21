<?php

namespace App\Services;

use App\Repositories\Advertisement\AdvertisementRepositoryInterface;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AdvertisementService extends BaseService
{

    /**
     * @param AdvertisementRepositoryInterface $repository
     */
    public function __construct(AdvertisementRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     *
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function read(Request $request): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->read($request);
    }

    /**
     * @param array $attributes
     * @param array $relation
     * @param array $productIds
     * @return Model
     */
    public function createWithRelations(array $attributes, array $relation, array $productIds=null): Model
    {
        return $this->repository->createWithRelations($attributes, $relation,$productIds);
    }

    /**
     * @param $advertisementId
     * @param $userId
     * @return mixed
     */
    public function show($advertisementId, $userId=null)
    {
        return $this->repository->show($advertisementId,$userId);
    }

    /**
     * @param $advertisementId
     * @param $attribute
     * @return mixed
     */
    public function updateWithRelation($advertisementId, $attribute)
    {
        return $this->repository->updateWithRelation($advertisementId,$attribute);
    }

    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }


}
