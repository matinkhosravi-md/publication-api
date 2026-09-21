<?php

namespace App\Traits;


use App\Services\BasketService;
use App\Services\OrderService;
use App\Services\TaxService;
use App\Services\TransferService;
use Illuminate\Http\Request;

trait OrderFullPrice
{
    public static function getFullPriceOfBasket(int $userId)
    {
        $basketService = app()->make(BasketService::class);
        $basketId=$basketService->readBasketIdOfUser($userId);
        return $basketService->getFullPriceOfUser($basketId);
    }

    public static function getPriceOfTransfer(int $transferId)
    {
        $transferService = app()->make(TransferService::class);
        return $transferService->show($transferId)->price;
    }

    public static function getPriceOfTax(int $taxId)
    {
        $taxService = app()->make(TaxService::class);
        return $taxService->show($taxId)->price;
    }

    public function updateFullPriceOfOrder(int $orderId)
    {
        $orderService = app()->make(OrderService::class);
        return $orderService->show($orderId);
    }

    public function fetchAndUpdate($orderId , $input)
    {
        $orderService  = app()->make(OrderService::class);
        return $orderService->updateAndFetch($orderId , $input);
    }
}
