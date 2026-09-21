<?php

namespace App\Services;


use App\Models\CreditCode;
use App\Repositories\CreditCode\CreditCodeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CreditCodeService extends BaseService
{

    /**
     * fieldService constructor.
     *
     * @param CreditCodeRepositoryInterface $repository
     */

    public function __construct(CreditCodeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param string $code
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function findByCode(string $code)
    {
        return $this->repository->findByCode($code);
    }

    /**
     * @param $attribute
     * @param $relation
     * @return \Illuminate\Database\Eloquent\Builder|Model|mixed
     */
    public function createWithRelation($attribute,$relation)
    {
        return $this->repository->createWithRelation($attribute,$relation);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function readSingle(int $id): ?Model
    {
        return $this->repository->readSingle($id);
    }

    /**
     * @param $creditCode
     * @return mixed
     */
    public function updateFlag($creditCode,$userId)
    {
        return $this->repository->updateFlag($creditCode,$userId);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function getProductIdByRelationWithCreditCode($id)
    {
        return $this->repository->getProductId($id);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function checkUserHasCreditCode($id)
    {
        return $this->repository->checkCreditCodeIsForUser($id);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function checkProductHasCreditCode($id)
    {
        return $this->repository->checkCreditCodeIsForProduct($id);
    }

    public function createRelationOrder($code,$order_id)
    {
        return $this->repository->createRelationOrder($code,$order_id);
    }
}
