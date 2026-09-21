<?php


namespace App\Traits;


use App\Services\CreditCodeService;
use App\Services\OrderService;
use App\Services\UserService;
use Morilog\Jalali\Jalalian;

trait UserCheckCreditCode
{

    /**
     * @param $order
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function checkUserHasCreditCode($order)
    {
        $userService = app()->make(UserService::class);
        return $userService->userHasCreditCode($order);
    }

    public function checkCreditCodeStatusForUser(int $user)
    {
        $userService = app()->make(UserService::class);
        return $userService->checkIsUsedCreditCode($user);
    }
}
