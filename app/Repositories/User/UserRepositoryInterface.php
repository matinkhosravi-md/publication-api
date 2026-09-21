<?php

namespace App\Repositories\User;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface UserRepositoryInterface
{
    /**
     * @param array $request
     * @return mixed
     */
    public function registerByPhoneNumber(array $request);

    /**
     * @param $user
     * @param int $productId
     * @return mixed
     */
    public function ownsProduct($user, int $productId);

    /**
     * @param array $inputs
     * @return mixed
     */
    public function createUserField(array $inputs);

    /**
     * @return mixed
     */
    public function deleteAllField();

    /**
     * @param array $inputs
     * @return mixed
     */
    public function createUserOrientation(array $inputs);

    /**
     * @return mixed
     */
    public function deleteAllOrientation();

    /**
     * @param int $userId
     * @return mixed
     */
    public function markPhoneNumberAsUnverified(int $userId);

    /**
     * @param int $userId
     * @return mixed
     */
    public function markPhoneNumberAsVerified(int $userId);

    /**
     * @param int $userId
     * @return mixed
     */
    public function hasVerifiedPhoneNumber(int $userId);

    /**
     * @param int $userId
     * @return mixed
     */
    public function getPhoneNumberForVerification(int $userId);

    /**
     * @param int $userId
     * @return mixed
     */
    public function hasProfile(int $userId);

    /**
     * @param int $userId
     * @param string $role
     * @return mixed
     */
    public function hasRole(int $userId, string $role);

    /**
     * @param int $userId
     * @return mixed
     */
    public function markProfileAsComplete(int $userId);

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model;

    /**
     * @param int $id
     * @return mixed
     */
    public function deviceLimitExpire(int $id);

    /**
     * @param int $id
     * @return mixed
     */
    public function markDeviceLimitAsExpired(int $id);

    /**
     * @param $productId
     * @return mixed
     */
    public function hasWatchlist($productId);

    /**
     * @param int $user
     * @return mixed
     */

    public function userHasCreditCode(int $user): Model;

    /**
     * @param $userId
     * @return mixed
     */
    public function addDeviceChange($userId);

    /**
     * @param $userId
     * @return mixed
     */
    public function markDeviceLimitAsClean($userId);

    /**
     * @param $userId
     * @return mixed
     */
    public function getPublisherId($userId);

    /**
     * @param $userId
     * @return mixed
     */
    public function getCreatorId($userId);

    /**
     * @param $phone
     * @return mixed
     */
    public function getUserByPhone($phone);

    /**
     * @return mixed
     */
    public function supportUser();

    /**
     * @param $userId
     * @param $attributes
     * @return mixed
     */
    public function updateFcmToken($userId, $attributes);


    /**
     * @return mixed
     */
    public function checkSubscriptionStatus(): mixed;

    /**
     * @param $userId
     * @return Model|Builder|null
     */
    public function activeSubscription($userId): Model|Builder|null;


}
