<?php

namespace App\Repositories\User;

use App\Enums\StatusDeviceEnum;
use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    /**
     * UserRepository constructor.
     *
     * @param User $model
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $request
     * @return array|string
     */
    public function registerByPhoneNumber(array $request)
    {
        $user = $this->model->query()->where($request)->firstOr(function () use ($request) {
            $user = new User();
            $user->phone = $request['phone'];
            $user->country_code_id = $request['country_code_id'];
            $user->save();
            return $user;
        });
        return $user;
    }

    /**
     * @param mixed $user
     * @param int $productId
     *
     * @return mixed
     */
    public function ownsProduct($user, int $productId)
    {
        return $user->products()->find($productId);
    }

    /**
     * @param array $inputs
     * @return mixed
     */
    public function createUserField(array $inputs)
    {
        $sync = $this->find(request()->user()->id);
        return $sync->fields()->sync($inputs);
    }

    /**
     * @return mixed
     */
    public function deleteAllField()
    {
        $sync = $this->find(request()->user()->id);
        return $sync->fields()->detach();
    }

    /**
     * @param array $inputs
     * @return mixed
     */
    public function createUserOrientation(array $inputs)
    {
        $sync = $this->find(request()->user()->id);
        return $sync->orientations()->sync($inputs);
    }

    /**
     * @return mixed
     */
    public function deleteAllOrientation()
    {
        $sync = $this->find(request()->user()->id);
        return $sync->orientations()->delete();
    }

    /**
     * @param int $userId
     * @return int
     */
    public function markPhoneNumberAsUnverified(int $userId)
    {
        return $this->model::query()->where('id', $userId)->update([
            'phone_number_verified_at' => null,
        ]);
    }

    /**
     * @param int $userId
     * @return int
     */
    public function markPhoneNumberAsVerified(int $userId)
    {
        return $this->model::query()->where('id', $userId)->update([
            'phone_number_verified_at' => $this->model->freshTimestamp(),
        ]);
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function hasVerifiedPhoneNumber(int $userId)
    {
        return !is_null($this->model::query()->where('id', $userId)->first()->phone_number_verified_at);
    }

    /**
     * @param int $userId
     * @return mixed
     */
    public function getPhoneNumberForVerification(int $userId)
    {
        return $this->model->query()->where('id', $userId)->first()->phone;
    }

    /**
     * Determine if the user has a profile.
     *
     * @param int $userId
     * @return bool
     */
    public function hasProfile(int $userId)
    {
        return (bool)$this->model::query()->where('id', $userId)->first()->has_profile;
    }

    /**
     * @param int $userId
     * @param string $role
     * @return bool
     */
    public function hasRole(int $userId, string $role)
    {
        return (bool)$this->model::query()->where('id', $userId)->where('role', $role)->first();
    }

    /**
     * Mark the given user's has_profile as true.
     *
     * @param int $userId
     * @return bool
     */
    public function markProfileAsComplete(int $userId)
    {
        return $this->model::query()->where('id', $userId)->update([
            'has_profile' => true,
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request)
    {
	
	$results= null === $request->get('q') ? $this->model->query() : $this->model->query()->where('name','LIKE' , "%{$request->get('q')}%" )->orWhere('phone','LIKE',"%{$request->get('q')}%")->orWhere('email','LIKE',"%{$request->get('q')}%");


	/*return $this->model->query()->orderByDesc('id')->paginate($request->input('perPage'));*/
	return $results->orderByDesc('id')->paginate($request->input('perPage'));
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->model::query()->where('id', $id)->with(['userHasProducts', 'orders', 'fields', 'orientations', 'addresses', 'comments', 'devices', 'creditCode'])->first();
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deviceLimitExpire(int $id)
    {
        return (bool)$this->model::query()->where('id', $id)->first()->device_limit;
    }

    /**
     * @param int $id
     * @return bool
     */
    public function markDeviceLimitAsExpired(int $id)
    {
        return !!$this->model::query()->where('id', $id)->update([
            'device_limit' => 1,
        ]);
    }

    /**
     * @param $productId
     * @return Model|null
     */
    public function hasWatchlist($productId)
    {
        $user = $this->find(request()->user()->id);
        $user->userHasWatchlist()->attach($productId);
        return $user;
    }

    /**
     * @param int $user
     * @return Builder|Model|object|null
     */

    public function userHasCreditCode(int $user): Model
    {
        return $this->model->query()->where('id', $user)->with('creditCode')->first();
    }

    /**
     * @param $userId
     * @return int
     */
    public function addDeviceChange($userId)
    {
        return $this->model->query()->where('id', $userId)->increment('device_change');
    }

    public function markDeviceLimitAsClean($userId)
    {
        return !!$this->model->query()->where('id', $userId)->update([
            'device_limit' => 0,
        ]);
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function getPublisherId($userId)
    {
        $user = $this->find($userId);
        return $user->publisher()->first()->id;
    }

    /**
     * @param $userId
     * @return mixed
     */
    public function getCreatorId($userId)
    {
        $user = $this->find($userId);
        return $user->creator()->first()->id;
    }

    /**
     * @param $phone
     * @return Builder|Model|object|null
     */
    public function getUserByPhone($phone)
    {
        return $this->model->query()->where('phone', $phone)->first();
    }

    public function searchUsersByPhone($phone)
    {
        return $this->model->query()->where('phone', 'LIKE', '%' . $phone . '%')->get();
    }

    /**
     * @return Builder|Model|object|null
     */
    public function supportUser()
    {
        return $this->model->query()->where('role', UserTypeEnum::SUPPORTER()->value)->first();
    }

    public function updateFcmToken($userId, $attributes)
    {
        $users = $this->find($userId);
        return $users->devices()->update($attributes);
    }


    /**
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection|null
     */
    public function checkSubscriptionStatus(): \Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection|array|null
    {
        $inactiveUsers = $this->model->query()->whereHas('subscription')->get()->map(function ($item) {
            if ($item->subscription_time < 0) {
                $userHasProduct = User::find($item->id);
                return $userHasProduct->userHasProducts()->wherePivot('vip_customer', '=', 1)->detach();
            }
        });

        if ($inactiveUsers)
            return $inactiveUsers;
        return null;
    }

    /**
     * @param $userId
     * @return Model|Builder|null
     */
    public function activeSubscription($userId): Model|Builder|null
    {
        return $this->model->query()->with('subscription')->whereHas('subscription', function ($query) {
            $query->whereDate('expired_at', '>', Carbon::now());
        })->where('id', $userId)->first();
    }
}
