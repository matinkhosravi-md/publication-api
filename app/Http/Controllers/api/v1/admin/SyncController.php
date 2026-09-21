<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\sync\getProductDetailRequest;
use App\Services\UserProductService;
use App\Services\UserService;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    protected $wordpressService;
    protected $userService;
    protected $userProductService;

    public function __construct(UserService $userService, UserProductService $userProductService)
    {
        $this->userService = $userService;
        $this->userProductService = $userProductService;
    }

    public function sync(getProductDetailRequest $request)
    {
        $input = $request->only(['phone']);
        $input["country_code_id"] = 1;
        $user = $this->registerUser($input);
        $sync = $this->syncToApp($user->id, $request->input('product_id'));
        return success('User And Product Successfully Sync', $sync);
    }

    public function syncToApp(int $userId, array $productIds)
    {
        return $this->userProductService->syncUserProduct($userId, $productIds,0);
    }

    public function registerUser(array $input)
    {
        return $this->userService->registerByPhoneNumber($input)["user"];
    }
}
