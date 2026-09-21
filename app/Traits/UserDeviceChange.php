<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 07/12/2021
 * Time: 12:12 PM
 */

namespace App\Traits;


use App\Services\UserService;

trait UserDeviceChange
{
    public function addDeviceChangeCount($userId)
    {
        $userService=app()->make(UserService::class);
      return  $userService->addDeviceChange($userId);
    }

}