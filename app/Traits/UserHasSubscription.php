<?php

namespace App\Traits;

use App\Enums\BasketStatusEnum;
use App\Enums\BasketTypeEnum;
use App\Http\Controllers\api\v1\BasketController;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

trait UserHasSubscription
{
    public function storeSubscriptionDuration(int $subscriptionId, int $userId)
    {
        $subscription = app()->make(SubscriptionService::class);
        return $subscription->storeUserSubscription($subscriptionId, $userId);
    }
}
