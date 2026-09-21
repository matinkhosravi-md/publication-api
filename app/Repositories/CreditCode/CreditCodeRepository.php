<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/19/2021
 * Time: 11:10 AM
 */

namespace App\Repositories\CreditCode;


use App\Models\CreditCode;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CreditCodeRepository extends BaseRepository implements CreditCodeRepositoryInterface
{

    /**
     * CreditCodeRepository constructor.
     * @param CreditCode $model
     */
    public function __construct(CreditCode $model)
    {
        parent::__construct($model);
    }

    /**
     * @param string $code
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function findByCode(string $code)
    {
        return $this->model->query()->where('code', $code)->first();
    }

    /**
     * @param $attribute
     * @param $relation
     * @return \Illuminate\Database\Eloquent\Builder|Model|mixed
     */
    public function createWithRelation($attribute, $relation): Model
    {

        $createCode = $this->model->query()->create($attribute);
        if (isset($relation['product_id'])) {
            $createCode->products()->sync($relation['product_id']);
        }

        if (isset($relation['user_id'])) {
            $createCode->user()->sync($relation['user_id']);
        }
        return $createCode;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator
    {
        return $this->model->query()->orderByDesc('id')->paginate($request->input('perPage'));
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function readSingle(int $id): Model
    {
        return $this->model::query()->where('id', $id)->with(['user', 'products'])->first();
    }

    /**
     * @param $creditCode
     * @return mixed
     */
    public function updateFlag($creditCode,$userId)
    {
        return $creditCode->user()->where('id',$userId)->update([
            "is_used_credit_code"=>1
        ]);
    }

    public function checkCreditCodeIsForUser(int $id)
    {
        $creditCode = $this->find($id);
        return $creditCode->user()->where('user_id', request()->user()->id)->first();
    }

    public function checkCreditCodeIsForProduct(int $id)
    {
        $creditCode = $this->find($id);
        return $creditCode->products()->first();
    }

    public function getProductId($id)
    {
        $creditCode = $this->find($id);
        return $creditCode->products()->first()->pivot->product_id;
    }

    public function createRelationOrder($code, $order_id)
    {
        $creditCode = $this->findByCode($code);
        $creditCode->orders()->attach($order_id);
    }
}
