<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 05:08 PM
 */

namespace App\Repositories\Account;


interface AccountRepositoryInterface
{
    /**
     * @param $accountId
     * @return mixed
     */
    public function show($accountId);

    /**
     * @param $userId
     * @return mixed
     */
    public function active($userId);

}