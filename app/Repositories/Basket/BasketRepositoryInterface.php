<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 4:01 PM
 */

namespace App\Repositories\Basket;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface BasketRepositoryInterface
{
    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator;

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model;

    /**
     * @param array $basketId
     * @return mixed
     */
    public function getFullPriceOfUser(array $basketId);

    /**
     * @param array $basketId
     * @return mixed
     */
    public function pluckProduct(array $basketId);

    /**
     * @param int $userId
     * @return mixed
     */
    public function readBasketIdOfUser(int $userId);

    /**
     * @param $userId
     * @param $basketItem
     * @param $type
     * @param $creditPrice
     * @return mixed
     */
    public function updateBasketItemPrice($userId, $basketItem, $type, $creditPrice);


    /**
     * @param int $userId
     * @param int $productId
     * @param int $orderId
     * @return mixed
     */

    public function findProductId(int $userId, int $productId,int $orderId);

    /**
     * @param int $id
     * @return int
     */
    public function countBasketItem(int $id): int;

    /**
     * @param $basketIds
     * @return mixed
     */
    public function getOrderId($basketIds);

    /**
     * @param array $attribute
     * @return mixed
     */
    public function userHasThisProductBefore(array $attribute);

    /**
     * @param string $type
     * @return mixed
     */
    public function getOrderByProductType(string $type);

    /**
     * @param array $basketId
     * @return mixed
     */
    public function pluckProductFromPackage(array $basketId);

    /**
     * @param $publisherId
     * @return mixed
     */
    public function BasketReportForPublisherSale($publisherId);


    /**
     * @return mixed
     */
    public function getOrderOfPackageType();

    public function checkPhysicalBookIsReady($productId, $userId);

    public function checkEBookIsReady($productId, $userId);
}
