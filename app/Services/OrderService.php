<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 6/1/2021
 * Time: 2:36 PM
 */

namespace App\Services;


use App\Models\Order;
use App\Repositories\Order\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class OrderService extends BaseService
{

    /**
     * OrderService constructor.
     * @param OrderRepositoryInterface $repository
     */
    public function __construct(OrderRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param $price
     * @param $orderId
     * @param $creditCodePrice
     * @param $type
     * @return Model|null
     */
    public function updateOrderPriceWithCreditCode($price, $orderId, $creditCodePrice, $type)
    {
        return $this->repository->updateOrderPriceWithCreditCode($price, $orderId, $creditCodePrice, $type);
    }

    /**
     * @param int $id
     * @param int $productId
     * @return mixed
     */
    public function existProductCodeInBasket(int $id, int $productId)
    {
        return $this->repository->existProductCodeInBasket($id, $productId);
    }

    /**
     * @param array $inputs
     * @param array $basketId
     * @return Model|null
     */
    public function createWithRelation(array $inputs, array $basketId , $subscriptionId): ?Model
    {
        return $this->repository->createWithRelation($inputs, $basketId , $subscriptionId);
    }

    /**
     * @param Request $request
     * @return Collection
     */
    public function read(Request $request) :Collection
    {
        return $this->repository->readAll($request);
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
     * @return mixed
     */
    public function checkUsingCreditCode(int $id)
    {
        return $this->repository->checkUsingCreditCode($id);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getAllOrders(Request $request)
    {
        return $this->repository->getAllOrders($request);
    }

    /**
     * @return mixed
     */
    public function getOrderOfToday()
    {
        return $this->repository->getOrderOfToday();
    }

    /**
     * @return mixed
     */
    public function getBookOrderOfToday()
    {
        return $this->repository->getBookOrderOfToday();
    }


    /**
     * @return mixed
     */
    public function getOrderOfLastMonth()
    {
        return $this->repository->getOrderOfLastMonth();
    }

    /**
     * @param array $orderIds
     * @return mixed
     */
    public function deleteAllOrderIds(array $orderIds)
    {
        return $this->repository->deleteAll($orderIds);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function creditCodeCost($id)
    {
        return $this->repository->creditCodeCost($id);
    }

    /**
     * @param $publisherId
     * @return mixed
     */
    public function saleReportForPublisher($publisherId)
    {
        return $this->repository->saleReportForPublisher($publisherId);
    }

    public function saleReportForCreator($attributes)
    {
        return $this->repository->saleReportForCreator($attributes);
    }

    public function updateCreditCodeFlag($orderId,$userId)
    {
        return $this->repository->updateCreditCodeFlag($orderId,$userId);
    }
}
