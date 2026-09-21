<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:28 PM
 */

namespace App\Repositories\UserProduct;


use Illuminate\Http\Request;

interface UserProductRepositoryInterface
{
    /**
     * @param int $userId
     * @param array $productIds
     * @return mixed
     */
    public function syncUserProduct(int $userId, array $productIds, bool $vipCustomer): mixed;

    /**
     * @param $userId
     * @param $productIds
     * @param $license
     * @return mixed
     */
    public function syncProductLicense($userId, $productIds , $license);

    /**
     * @param Request $request
     * @return mixed
     */
    public function readLatest(Request $request);

    /**
     * @param Request $request
     * @return mixed
     */
    public function readWatchlist(Request $request);

    /**
     * @param Request $request
     * @return mixed
     */
    public function userHasBuy(Request $request): mixed;

    /**
     * @param Request $request
     * @return mixed
     */
    public function userHasBuyArray(Request $request): mixed;


    /**
     * @param $userId
     * @return mixed
     */
    public function getUserInfo($userId): mixed;

}
