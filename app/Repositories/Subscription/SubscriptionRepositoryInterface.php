<?php

namespace App\Repositories\Subscription;

use Illuminate\Http\Request;

interface SubscriptionRepositoryInterface
{

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request): mixed;

    /**
     * @param int $id
     * @return mixed
     */
    public function show(int $id): mixed;


}
