<?php

namespace App\Services;


use App\Enums\BasketStatusEnum;
use App\Repositories\Basket\BasketRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BasketService extends BaseService
{

    /**
     * BasketService constructor.
     * @param BasketRepositoryInterface $repository
     */
    public function __construct(BasketRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function findProductId($user_id, $productId,$order_id)
    {
        return $this->repository->findProductId($user_id, $productId,$order_id);
    }

    public function read(Request $request)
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
     * @param array $basketId
     * @return mixed
     */
    public function getFullPriceOfUser(array $basketId)
    {
        return $this->repository->getFullPriceOfUser($basketId);
    }


    /**
     * @param array $basketId
     * @return mixed
     */
    public function pluckProduct(array $basketId)
    {
        return $this->repository->pluckProduct($basketId);
    }

    public function pluckProductFromPackage(array $basketId)
    {
        return $this->repository->pluckProductFromPackage($basketId);
    }

    /**
     * @param int $userId
     * @return mixed
     */
    public function readBasketIdOfUser(int $userId)
    {
        return $this->repository->readBasketIdOfUser($userId);
    }

    /**
     * @param int $user
     * @param int $product
     * @return mixed
     */
    public function getBasketItemPrice(int $user, int $product)
    {
        return $this->repository->getBasketItemPrice($user, $product);
    }

    /**
     * @param $userId
     * @param $basketItem
     * @param $type
     * @param $creditPrice
     * @return mixed
     */
    public function updateBasketItemPrice($userId, $basketItem, $type, $creditPrice)
    {
        return $this->repository->updateBasketItemPrice($userId, $basketItem, $type, $creditPrice);
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function countBasketItemByUserId(int $id)
    {
        return $this->repository->countBasketItem($id);
    }



    /**
     * @param $basketIds
     * @return mixed
     */
    public function getOrderIdOfThisBasket($basketIds)
    {
        return $this->repository->getOrderId($basketIds);
    }

    /**
     * @param array $attribute
     * @return mixed
     */
    public function userHasThisProductBefore(array $attribute)
    {
        return $this->repository->userHasThisProductBefore($attribute);
    }


    /**
     * @param string $type
     * @return mixed
     */
    public function getOrderByProductType(string $type)
    {
        return $this->repository->getOrderByProductType($type);
    }


    /**
     * @param $publisherId
     * @return mixed
     */
    public function BasketReportForPublisherSale($publisherId)
    {
        return $this->repository->BasketReportForPublisherSale($publisherId);
    }

    public function checkPhysicalBookIsReady($productId,$userId)
    {
        return $this->repository->checkPhysicalBookIsReady($productId,$userId);
    }

    public function checkEBookIsReady($productId,$userId)
    {
        return $this->repository->checkEBookIsReady($productId,$userId);
    }
}
