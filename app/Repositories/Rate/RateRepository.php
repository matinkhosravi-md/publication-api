<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 2:58 PM
 */

namespace App\Repositories\Rate;


use App\Models\Rating;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RateRepository extends BaseRepository implements RateRepositoryInterface
{
    /**
     * PublisherRepository constructor.
     *
     * @param Rating $model
     */
    public function __construct(Rating $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $productId
     * @param $userId
     * @return mixed
     */
    public function show($productId,$userId)
    {
        $rate = $this->model->query();
        $rate = $rate->where('product_id', $productId);
        $rate = $rate->where('user_id',$userId)->first();
        return $rate;
    }

    /**
     * @param int $productId
     * @return int
     */
    public function countRateOfProduct(int $productId)
    {
        return $this->model->query()->where('product_id', $productId)->count();
    }

    /**
     * @param int $productId
     * @param int $range
     * @return int
     */
    public function getAverageOfRateRange(int $productId, int $range)
    {
        return $this->model->query()->where('product_id', $productId)->where('rate', $range)->count();
    }

    /**
     * @param int $productId
     * @return int
     */
    public function getAverageRateOfProduct(int $productId)
    {
        return $this->model->query()->where('product_id', $productId)->average('rate');
    }

    /**
     * @param $inputs
     * @return \Illuminate\Database\Eloquent\Builder|Model
     */
    public function createOrUpdate($inputs)
    {
        return $this->model->query()->updateOrCreate([
            'user_id' => $inputs["user_id"],
            'product_id' => $inputs['product_id']
        ],
            [
                'rate' => $inputs['rate']
            ]);
    }
}
