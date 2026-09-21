<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 6/16/2021
 * Time: 3:19 PM
 */

namespace App\Traits;


use App\Services\AddressService;

trait makeAddressPriority
{
    public static function makeAddressPriority(int $addressId){
        $addressService = app()->make(AddressService::class);
        return  $addressService->addressBecomePriority($addressId);
    }
}
