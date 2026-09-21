<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/19/2021
 * Time: 11:10 AM
 */

namespace App\Repositories\CreditCode;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface CreditCodeRepositoryInterface
{
    /**
     * @param string $code
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function findByCode(string $code);

    /**
     * @param $attribute
     * @param $relation
     * @return Model
     */
    public function createWithRelation($attribute,$relation): Model;

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator;

    /**
     * @param int $id
     * @return Model
     */
    public function readSingle(int $id): Model;

    /**
     * @param $creditCode
     * @return mixed
     */
    public function updateFlag($creditCode,$userId);

    /**
     * @param int $id
     * @return mixed
     */
    public function checkCreditCodeIsForUser(int $id);

    /**
     * @param int $id
     * @return mixed
     */
    public function checkCreditCodeIsForProduct(int $id);

    /**
     * @param $id
     * @return mixed
     */
    public function getProductId($id);

    /**
     * @param $code
     * @param $order_id
     * @return mixed
     */
    public function createRelationOrder($code, $order_id);

}
