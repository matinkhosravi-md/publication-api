<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\wordpress\getSubscriptionDurationRequest;
use App\Http\Requests\admin\wordpress\getWordpressDetailRequest;
use App\Http\Requests\admin\wordpress\subscriptionDiscountPercentRequest;
use App\Services\UserProductService;
use App\Services\UserService;
use App\Services\WordpressService;
use App\Traits\UserHasSubscription;
use Illuminate\Http\JsonResponse;

class WordpressController extends Controller
{

    use UserHasSubscription;

    protected WordpressService $wordpressService;
    protected UserService $userService;
    protected UserProductService $userProductService;

    public function __construct(WordpressService $wordpressService, UserService $userService, UserProductService $userProductService)
    {
        $this->wordpressService = $wordpressService;
        $this->userService = $userService;
        $this->userProductService = $userProductService;
    }

    /**
     * @param getWordpressDetailRequest $request
     * @return JsonResponse
     */
    public function getWordpressDetail(getWordpressDetailRequest $request): JsonResponse
    {
        $phone = $request->input('phone');
        $input["phone"] = '0' . $phone;
        $input["country_code_id"] = 1;
        $user = $this->registerUser($input);
        $productIds = $this->findByWordpressId($request->input('wordpress_id'), $request->input('type'));
        $sync = $this->syncWordpressToApp($user->id, $productIds);
        return success('User And Product Successfully Sync', $sync);
    }

    /**
     * @param array $wordpressId
     * @param string $type
     * @return mixed
     */
    public function findByWordpressId(array $wordpressId, string $type): mixed
    {
        return $this->wordpressService->findByWordpressId($wordpressId, $type);
    }

    /**
     * @param int $userId
     * @param array $productIds
     * @return mixed
     */
    public function syncWordpressToApp(int $userId, array $productIds): mixed
    {
        return $this->userProductService->syncUserProduct($userId, $productIds, 0);
    }

    /**
     * @param array $input
     * @return mixed
     */
    public function registerUser(array $input): mixed
    {
        $template = 'addproduct';
        return $this->userService->registerByPhoneNumber($input, $template)["user"];
    }

    /**
     * @param getSubscriptionDurationRequest $request
     * @return JsonResponse
     */
    public function getSubscriptionDuration(getSubscriptionDurationRequest $request)
    {
        $phone='0'.$request->get('phone');
        $user = $this->userService->getUserByPhone($phone);
        $subscription = $this->userService->activeSubscription($user->id);
        if ($subscription != null)
            return success('اشتراک فعال کاربر با موفقیت نمایش داده شد.', $subscription->subscription);
        return success('اشتراک فعال ندارد', $subscription);
    }

    /**
     * @param subscriptionDiscountPercentRequest $request
     * @return JsonResponse
     */
    public function subscriptionDiscountPercent(subscriptionDiscountPercentRequest $request): JsonResponse
    {
        $phone = '0' . $request->input('phone');
        $user = $this->userService->getUserByPhone($phone);
        return success("درصد تخفیف با موفقیت نمایش داده شد.", $user->subscription_discount);

    }
}
