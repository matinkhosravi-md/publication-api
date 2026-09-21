<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 04/01/2022
 * Time: 05:25 PM
 */

namespace App\Repositories\Bank;


interface BankRepositoryInterface
{
    /**
     * @return mixed
     */
    public function readAll();

    /**
     * @param $bankId
     * @return mixed
     */
    public function show($bankId);


}