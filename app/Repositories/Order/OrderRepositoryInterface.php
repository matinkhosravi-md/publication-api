<?php


namespace App\Repositories\Order;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface OrderRepositoryInterface
{
    /**
     * @param array $inputs
     * @param array $basketId
     * @return Model
     */
    public function createWithRelation(array $inputs, array $basketId , array $subscriptionId): Model;

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function readAll(Request $request): Collection;

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;

    /**
     * @param $price
     * @param $orderId
     * @param $creditCodePrice
     * @param $type
     * @return mixed
     */
    public function updateOrderPriceWithCreditCode($price, $orderId, $creditCodePrice, $type);

    /**
     * @param int $id
     * @param int $productId
     * @return mixed
     */
    public function existProductCodeInBasket(int $id, int $productId);

    /**
     * @param int $id
     * @return mixed
     */
    public function checkUsingCreditCode(int $id);

    /**
     * @param Request $request
     * @return mixed
     */
    public function getAllOrders(Request $request);

    /**
     * @param array $orderIds
     * @return mixed
     */
    public function deleteAll(array $orderIds);


    /**
     * @return mixed
     */
    public function getOrderOfLastMonth();

    /**
     * @param $filter
     * @return mixed
     */
    public function getOrderPaymentsStatus($filter);

    /**
     * @param $filter
     * @return mixed
     */
    public function getOrderOfEachDriver($filter);

    /**
     * @param $id
     * @return mixed
     */
    public function creditCodeCost($id);

    /**
     * @param $publisherId
     * @return mixed
     */
    public function saleReportForPublisher($publisherId);

    /**
     * @param $inputs
     * @return mixed
     */
    public function saleReportForCreator($inputs);

}
