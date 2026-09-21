<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Requests\admin\Advertisement\AdvertisementDestroyRequest;
use App\Http\Requests\admin\Advertisement\AdvertisementIndexRequest;
use App\Http\Requests\admin\Advertisement\AdvertisementUpdateRequest;
use App\Http\Requests\publisher\Advertisement\ShowAdvertisementRequest;
use App\Services\AdvertisementService;
use App\Enums\AdvertisementStatusEnum;
use App\Enums\AdvertisementTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\GetProductIds;
use Carbon\Carbon;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    use GetProductIds;

    /**
     * @var AdvertisementService
     */
    protected $advertisementService;

    public function __construct(AdvertisementService $advertisementService)
    {
        $this->advertisementService = $advertisementService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param AdvertisementIndexRequest $request
     * @return JsonResponse
     */
    public function index(AdvertisementIndexRequest $request): JsonResponse
    {
        return success('تبلیغات با موفقیت نمایش داده شد.', $this->advertisementService->readAll($request));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowAdvertisementRequest $request
     * @return JsonResponse
     */
    public function show(ShowAdvertisementRequest $request): JsonResponse
    {
        return success('تبلیغ با موفقیت نمایش داده شد.', $this->advertisementService->show($request->input('advertisement_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param AdvertisementUpdateRequest $request
     * @return JsonResponse
     */
    public function update(AdvertisementUpdateRequest $request): JsonResponse
    {
        $inputs = $request->except('advertisement_id');
        $update = $this->advertisementService->updateAndFetch($request->input('advertisement_id'), $inputs);
        if ($update)
            return success('ویرایش تبلیغ شما با موفقیت انجام شد', $update);
        return failed('خطایی رخ داده است', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param AdvertisementDestroyRequest $request
     * @return JsonResponse
     */
    public function destroy(AdvertisementDestroyRequest $request): JsonResponse
    {
        return success('تبلیغ مورد نظر حذف شد', $this->advertisementService->delete($request->input('advertisement_id')));
    }
}
