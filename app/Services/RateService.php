<?php

namespace App\Services;


use App\Repositories\Rate\RateRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class RateService extends BaseService
{
    /**
     * AddressService constructor.
     * @param RateRepositoryInterface $repository
     */
    public function __construct(RateRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param $productId
     * @param $userId
     * @return Model|null
     */
    public function show($productId,$userId): ?Model
    {
        return $this->repository->show($productId,$userId);
    }

    public function getAverageOfRateRange(int $productId)
    {
        $percent = array();
        $rateNumberOfProduct = $this->repository->countRateOfProduct($productId);
//        $getAverageRateOfProduct=$this->repository->getAverageRateOfProduct($productId);
        foreach (Config::get('constants.RATE_RANGE') as $range) {
            $rateNumberOfProduct > 0 ? $percent[$range] = ($this->repository->getAverageOfRateRange($productId, $range) * 100) / $rateNumberOfProduct : $percent[$range] = 0;
//            $percent[$range] = ($this->repository->getAverageOfRateRange($productId, $range) * 100) / $rateNumberOfProduct;
        }
        $percent["average"] = $this->repository->getAverageRateOfProduct($productId);
        $percent["count"]=$rateNumberOfProduct;
        return $percent;
    }

    public function createOrUpdate($inputs){
       return $this->repository->createOrUpdate($inputs);
    }

}
