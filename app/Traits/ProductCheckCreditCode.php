<?php


namespace App\Traits;


use App\Services\BasketService;
use App\Services\OrderService;
use App\Services\ProductService;

trait ProductCheckCreditCode
{
    /**
     * @param int $user_id
     * @param int $productId
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function findProductInBasket(int $user_id, int $productId,$order_id)
    {
        $basketService = app()->make(BasketService::class);
        return $basketService->findProductId($user_id, $productId,$order_id);
    }

    /**
     * @param int $order
     * @param int $product
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function getProductHasCreditCode(int $order, int $product)
    {
        $orderService = app()->make(OrderService::class);
        return $orderService->existProductCodeInBasket($order, $product);
    }

    public function checkCreditCodeStatusForProduct(int $product)
    {
        $productService = app()->make(ProductService::class);
        return $productService->checkIsUsedCreditCode($product);
    }
}
