<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 05/01/2022
 * Time: 12:27 PM
 */

namespace App\Traits;


use App\Enums\BasketStatusEnum;
use App\Models\Basket;
use App\Services\BasketService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;

trait CheckOutSaleReport
{
    public function saleReportOfPublisherShare($userId)
    {
        return [
            'price_total' => $this->saleReport($this->getPublisherId($userId)->id),
            'sharing_price' => $this->sharingPrice($this->saleReport($this->getPublisherId($userId)->id), $this->getPublisherId($userId)->share),
            'share'=>$this->getPublisherId($userId)->share
        ];
    }

    public function getPublisherId($userId)
    {
        $userService = app()->make(UserService::class);
        return $userService->find($userId)->publisher->first();
    }

    public function saleReport($publisherId)
    {
        $basketService = app()->make(BasketService::class);
        return $basketService->BasketReportForPublisherSale($publisherId);
    }

    public function sharingPrice(int $price_total, int $share)
    {
        return $sharingPrice = ($price_total * $share) / 100;
    }
}