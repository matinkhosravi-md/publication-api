<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 05/01/2022
 * Time: 12:05 PM
 */

namespace App\Repositories\Checkout;


use App\Models\Checkout;
use App\Repositories\BaseRepository;

class CheckoutRepository extends BaseRepository implements CheckoutRepositoryInterface
{
    /**
     * CheckoutRepository constructor.
     * @param Checkout $model
     */
    public function __construct(Checkout $model)
    {
        parent::__construct($model);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|mixed
     */
    public function read($request, $perPage)
    {
        return $this->model->query()->with('account:id,card_number')->where('user_id', $request->user()->id)->paginate($perPage);
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function sumPrice($userId)
    {
        return $this->model->query()->with('account:id,card_number')->where('user_id', $userId)->sum('price');
    }
}