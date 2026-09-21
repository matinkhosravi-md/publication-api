<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 9:59 AM
 */

namespace App\Repositories\Address;


use Illuminate\Database\Eloquent\Model;

interface AddressRepositoryInterface
{
    /**
     * @param int $id
     * @param $userId
     * @return Model|null
     */
    public function show(int $id, $userId): ?Model;

    /**
     * @param int $id
     * @param $attribute
     * @return bool|null
     */
    public function addressBecomePriority(int $id, $attribute): ?bool;

    /**
     * @param $userId
     * @return mixed
     */
    public function countAddressByUserId($userId);

    /**
     * @param $userId
     * @return mixed
     */
    public function readByUserId($userId);

}
