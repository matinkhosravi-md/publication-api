<?php


namespace App\Traits;


use App\Services\BasketService;

trait UpdateBasketIdPrice
{
    public function updatePriceOfBasketItems(int $userId, $basketItem, string $type,float $creditPrice)
    {
        $basketService = app()->make(BasketService::class);
        return $basketService->updateBasketItemPrice($userId, $basketItem , $type , $creditPrice);
    }
}
