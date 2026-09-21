<?php


namespace App\Traits;


use App\Services\CreditCodeService;
use App\Services\OrderService;

trait CreditCodeForOrder
{
    /**
     * @param int $orderId
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function checkOrderIsUsedCreditCode(int $orderId)
    {
        $orderService = app()->make(OrderService::class);
        return $orderService->checkUsingCreditCode($orderId);
    }
}
