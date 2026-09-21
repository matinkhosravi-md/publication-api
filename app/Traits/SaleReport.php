<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/10/2021
 * Time: 02:13 PM
 */

namespace App\Traits;


use App\Services\BasketService;
use App\Services\OrderService;
use App\Services\UserService;

trait SaleReport
{
    public  function saleReportPublisher(int $publisherId){
        $orderService = app()->make(OrderService::class);
        return  $orderService->saleReportForPublisher($publisherId);
    }

    public  function saleReportCreator(int $creatorId){
        $orderService = app()->make(OrderService::class);
        return  $orderService->saleReportForCreator($creatorId);
    }

    public function getPublisherId($userId)
    {
        $userService=app()->make(UserService::class);
       return $userService->getPublisherId($userId);
    }

    public function getCreatorId($userId)
    {
        $userService=app()->make(UserService::class);
        return $userService->getCreatorId($userId);
    }
}