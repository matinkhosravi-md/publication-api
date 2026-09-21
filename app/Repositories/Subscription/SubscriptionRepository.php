<?php

namespace App\Repositories\Subscription;

use App\Models\Subscription;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubscriptionRepository extends BaseRepository implements SubscriptionRepositoryInterface
{

    /**
     * @param $model
     */
    public function __construct(Subscription $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request): mixed
    {
        return $this->model->query()->get();
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function show(int $id): mixed
    {
        return $this->model->query()->where('id', $id)->first();
    }

    public function storeUserSubscription($subscriptionId, $userId)
    {
        $subscriptionPlan = $this->find($subscriptionId);
        $subscriptionPlan->user()->attach([$userId], ['expired_at' => Carbon::now()->addMonths($subscriptionPlan->duration)]);
        return null;
    }

    /**
     * @param $duration
     * @return mixed
     */
    public function subscriptionDiscountPercent($userId): mixed
    {
        $subscriptionPlan = $this->model->query()->whereHas('user', function ($query) use ($userId) {
            $query->where('user_id', '=', $userId);
        })->first();
        return $subscriptionPlan->discount;
    }
}
