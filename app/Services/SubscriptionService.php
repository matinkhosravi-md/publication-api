<?php

namespace App\Services;

use App\Repositories\Subscription\SubscriptionRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionService extends BaseService
{

    /**
     * @param SubscriptionRepositoryInterface $repository
     */
    public function __construct(SubscriptionRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request): mixed
    {
        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function show(int $id): mixed
    {
        return $this->repository->show($id);
    }

    public function storeUserSubscription($subscriptionId,$userId)
    {
        return $this->repository->storeUserSubscription($subscriptionId, $userId);
    }

    /**
     * @return JsonResponse
     */
    public function checkExpiredSubscriptions(): JsonResponse
    {
        return $this->repository->checkExpiredSubscriptions();
    }

    public function subscriptionDiscountPercent($userId)
    {
        return $this->repository->subscriptionDiscountPercent($userId);
    }

}
