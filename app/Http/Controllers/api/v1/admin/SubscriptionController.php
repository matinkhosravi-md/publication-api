<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Subscription\DestroySubscriptionRequest;
use App\Http\Requests\admin\Subscription\ShowSubscriptionRequest;
use App\Http\Requests\admin\Subscription\StoreSubscriptionRequest;
use App\Http\Requests\admin\Subscription\UpdateSubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{

    protected SubscriptionService $subscriptionService;

    /**
     * @param SubscriptionService $subscriptionService
     */
    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $subscriptionsPlan = $this->subscriptionService->readAll($request);
        return success("پلن های اشتراک با موفقیت نمایش داده شدند", $subscriptionsPlan);
    }

    /**
     * @param ShowSubscriptionRequest $request
     * @return JsonResponse
     */
    public function show(ShowSubscriptionRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $subscriptionPlan = $this->subscriptionService->show($id);
        return success("پلن اشتراک با موفقیت نمایش داده شد", $subscriptionPlan);
    }

    /**
     * @param StoreSubscriptionRequest $request
     * @return JsonResponse
     */
    public function store(StoreSubscriptionRequest $request, Filesystem $filesystem): JsonResponse
    {
        $inputs = $request->only(['name', 'price', 'description', 'duration', 'discount', 'hex_color']);
        if ($request->has('file'))
            $inputs["icon"] = uploadFile($filesystem);
        $subscriptionPlan = $this->subscriptionService->create($inputs);
        return success("پلن اشتراک با موفقیت ذخیره شد", $subscriptionPlan);
    }

    public function update(UpdateSubscriptionRequest $request, Filesystem $filesystem): JsonResponse
    {
        $inputs = $request->only(['name', 'price', 'description', 'duration', 'discount', 'hex_color']);
        if ($request->has('file'))
            $inputs["icon"] = uploadFile($filesystem);
        $subscriptionPlan = $this->subscriptionService->updateAndFetch($request->input('id') , $inputs);
        return success("پلن اشتراک با موفقیت آپدیت شد", $subscriptionPlan);
    }

    /**
     * @param DestroySubscriptionRequest $request
     * @return JsonResponse
     */
    public function destroy(DestroySubscriptionRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $subscriptionPlan = $this->subscriptionService->delete($id);
        return success("پلن اشتراک با موفقیت حذف شد", $subscriptionPlan);
    }

    /**
     * @return JsonResponse
     */
    public function checkExpiredSubscriptions(): JsonResponse
    {
        $userIds = $this->subscriptionService->checkExpiredSubscriptions();
        return success("محصولات کاربرانی که اشتراکشان تمام شده بسته شد",);
    }
}
