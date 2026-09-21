<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 05/10/2021
 * Time: 09:43 AM
 */

namespace App\Traits;


use App\Services\BasketService;

trait OrderDeleteByBasketId
{
    public function getOrderIdWithThisBasketIds(array $basketIds)
    {
        $basketService = app()->make(BasketService::class);
        $orderId=$basketService->getOrderIdOfThisBasket($basketIds);
        return $orderId;
    }
}