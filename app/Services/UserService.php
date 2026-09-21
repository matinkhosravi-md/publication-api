<?php

namespace App\Services;


use App\Notifications\verifyPhone;
use App\Repositories\User\UserRepositoryInterface;
use App\Traits\MustHaveProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;

class UserService extends BaseService
{
    /**
     * UserService constructor.
     *
     * @param UserRepositoryInterface $repository
     */
    use MustHaveProfile;
    use Notifiable;

    public function __construct(UserRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param array $request
     * @param string $template
     * @return array|string
     */
    public function registerByPhoneNumber(array $request, string $template = 'verify')
    {
        $user = $this->repository->registerByPhoneNumber($request);
        $this->notify(new VerifyPhone($user, $template));
        return [
            'user' => $user,
        ];
    }

    /**
     * @param array $request
     *
     * @return array
     */
    public function getCredentials(array $request)
    {
        $username = $request['username'];
        $credentials = ['password' => $request['password']];
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = $username;
        } elseif (filter_var((int)$username, FILTER_VALIDATE_INT)) {
            $credentials['phone'] = $username;
        }
        return $credentials;
    }

    /**
     * @param mixed $user
     * @param int $productId
     *
     * @return mixed
     */
    public function ownsProduct($user, int $productId)
    {
        return $this->repository->ownsProduct($user, $productId);
    }

    /**
     * @param array $inputs
     * @return mixed
     */
    public function createUserField(array $inputs)
    {
        return $this->repository->createUserField($inputs);
    }

    /**
     * @return mixed
     */
    public function deleteAllField()
    {
        return $this->repository->deleteAllField();
    }

    /**
     * @param array $inputs
     * @return mixed
     */
    public function createUserOrientation(array $inputs)
    {
        return $this->repository->createUserOrientation($inputs);
    }

    /**
     * @return mixed
     */
    public function deleteAllOrientation()
    {
        return $this->repository->deleteAllOrientation();
    }

    /**
     * @param int $userId
     * @return bool|int
     */
    public function markContactAsVerified(int $userId)
    {
        if (!$this->hasVerifiedPhoneNumber($userId)) {
            return $this->markPhoneNumberAsVerified($userId);
        }
        return false;
    }

    /**
     * @param int $userId
     * @return int
     */
    public function markPhoneNumberAsUnverified(int $userId)
    {

        return $this->repository->markPhoneNumberAsUnverified($userId);
    }

    /**
     * @param int $userId
     * @return int
     */
    public function markPhoneNumberAsVerified(int $userId)
    {
        return $this->repository->markPhoneNumberAsVerified($userId);
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function hasVerifiedPhoneNumber(int $userId)
    {
        return $this->repository->hasVerifiedPhoneNumber($userId);
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function hasVerifiedContact(int $userId)
    {

        return $this->hasVerifiedPhoneNumber($userId);
    }

    /**
     * @param int $userId
     * @return mixed
     */
    public function getPhoneNumberForVerification(int $userId)
    {
        return $this->repository->getPhoneNumberForVerification($userId);
    }

    /**
     * @param int $userId
     * @return mixed
     */
    public function getContactForVerification(int $userId)
    {
        return $this->getPhoneNumberForVerification($userId);

    }

    /**
     * Determine if the user has a profile.
     *
     * @param int $userId
     * @return bool
     */
    public function hasProfile(int $userId)
    {
        return $this->repository->hasProfile($userId);
    }

    /**
     * @param int $userId
     * @param string $role
     * @return bool
     */
    public function hasRole(int $userId, string $role)
    {
        return $this->repository->hasRole($userId, $role);
    }

    /**
     * Mark the given user's has_profile as true.
     *
     * @param int $userId
     * @return bool
     */
    public function markProfileAsComplete(int $userId)
    {
        return $this->repository->markProfileAsComplete($userId);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function read(Request $request): LengthAwarePaginator
    {

        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->repository->show($id);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deviceLimitExpire(int $id)
    {
        return $this->repository->deviceLimitExpire($id);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function markDeviceLimitAsExpired(int $id)
    {
        return $this->repository->markDeviceLimitAsExpired($id);
    }

    /**
     * @param $productId
     * @return Model|null
     */
    public function hasWatchlist($productId)
    {
        return $this->repository->hasWatchlist($productId);
    }

    /**
     * @param int $user
     * @return mixed
     */
    public function userHasCreditCode(int $user)
    {
        return $this->repository->userHasCreditCode($user);
    }

    /**
     * @param int $userId
     * @return mixed
     */
    public function checkIsUsedCreditCode(int $userId)
    {
        return $this->repository->checkIsUsedCreditCode($userId);
    }

    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    public function addDeviceChange($userId)
    {
        return $this->repository->addDeviceChange($userId);
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function markDeviceLimitAsClean($userId)
    {
        return $this->repository->markDeviceLimitAsClean($userId);
    }

    public function getPublisherId($userId)
    {
        return $this->repository->getPublisherId($userId);
    }

    public function getCreatorId($userId)
    {
        return $this->repository->getCreatorId($userId);
    }

    public function getUserByPhone($phone)
    {
        return $this->repository->getUserByPhone($phone);
    }

    /**
     * @return mixed
     */
    public function supportUser()
    {
        return $this->repository->supportUser();
    }

    public function updateFcmToken($userId, $attributes)
    {
        return $this->repository->updateFcmToken($userId, $attributes);
    }

    /**
     * @return mixed
     */
    public function checkSubscriptionStatus(): mixed
    {
        return $this->repository->checkSubscriptionStatus();
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function activeSubscription($userId)
    {
        return $this->repository->activeSubscription($userId);
    }


    public function searchUserByPhone(string $phone)
    {
        return $this->repository->searchUsersByPhone($phone);
    }


}
