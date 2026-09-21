<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 05/01/2022
 * Time: 12:06 PM
 */

namespace App\Repositories\Checkout;


interface CheckoutRepositoryInterface
{
    /**
     * @param $request
     * @param $perPage
     * @return mixed
     */
    public function read($request, $perPage);

    /**
     * @param $userId
     * @return mixed
     */
    public function sumPrice($userId);

}