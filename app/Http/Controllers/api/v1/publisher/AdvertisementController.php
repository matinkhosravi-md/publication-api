<?php

namespace App\Http\Controllers\api\v1\publisher;

use App\Enums\AdvertisementTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\publisher\Advertisement\DestroyAdvertisementRequest;
use App\Http\Requests\publisher\Advertisement\ShowAdvertisementRequest;
use App\Http\Requests\publisher\Advertisement\StoreAdvertisementRequest;
use App\Http\Requests\publisher\Advertisement\UpdateAdvertisementRequest;
use App\Services\AdvertisementService;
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
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return success('تبلیغات ناشر با موفقیت نمایش داده شد.', $this->advertisementService->read($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAdvertisementRequest $request
     * @param Filesystem $filesystem
     * @return JsonResponse
     */
    public function store(StoreAdvertisementRequest $request, Filesystem $filesystem): JsonResponse
    {
        $inputs = $request->only([
            'start_date',
            'end_date',
            'type'
        ]);

        $inputs["user_id"] = $request->user()->id;
        $inputs["price"] = $this->getPrice($request);
        if ($request->input('type') == AdvertisementTypeEnum::BANNER()->value) {
            $relation = $request->only(['page']);
            $relation['file'] = uploadFileBase64();
            $request->has('field_id') ? $relation["field_id"] = $request->input('field_id') : null;
            $request->has('priority') ? $relation["priority"] = $request->input('priority') : null;
        } else
            $relation["file"] = uploadFileBase64(AdvertisementTypeEnum::VIDEO()->value);
        $advertisement = $this->advertisementService->createWithRelations($inputs, $relation, $request->input('product_ids'));
        if ($advertisement)
            return success('تبلیغ شما با موفقیت ثبت شد.', $advertisement);
        return failed('خطای ناشناخته ای پیش امده است', 500);
    }

    /**
     * Display the specified resource.
     *
     * @param ShowAdvertisementRequest $request
     * @return JsonResponse
     */
    public function show(ShowAdvertisementRequest $request): JsonResponse
    {
        return success('تبلیغ با موفقیت نمایش داده شد.', $this->advertisementService->show($request->input('advertisement_id'), $request->user()->id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAdvertisementRequest $request
     * @return JsonResponse
     */
    public function update(UpdateAdvertisementRequest $request): JsonResponse
    {
        $inputs["file"] = uploadFileBase64();
        $update = $this->advertisementService->updateWithRelation($request->input('advertisement_id'), $inputs);
        if ($update)
            return success('ویرایش تبلیغ شما با موفقیت انجام شد', $update);
        return failed('خطایی رخ داده است', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAdvertisementRequest $request
     * @return JsonResponse
     */
    public function destroy(DestroyAdvertisementRequest $request): JsonResponse
    {
        return success('تبلیغ مورد نظر حذف شد', $this->advertisementService->delete($request->input('advertisement_id')));
    }

    /**
     * @param Request $request
     * @return float|int
     */
    public function getPrice(Request $request)
    {
        $start_date = Carbon::createFromTimestamp(strtotime($request->input('start_date')));
        $diff = $start_date->diffInDays(Carbon::createFromTimestamp(strtotime($request->input('end_date'))));
        $functionName = 'get' . ucfirst($request->input('type')) . 'Price';
        return $this->$functionName($request, $diff);
    }

    /**
     * @param Request $request
     * @param $diff
     * @return float|int
     */
    protected function getBannerPrice(Request $request, $diff)
    {
        if ($request->input('page') !== 'home_slider') {
            $request->input('page') == 'field_category' ? $price = config('constants.field_category') : $price = config('constants.home_footer');
            return $price * $diff;
        } else {
            foreach (config('constants.home_slider') as $key => $value) {
                if ($key == $request->input('priority')) {
                    return $value * $diff;
                }
            }
        }
    }

    /**
     * @param Request $request
     * @param $diff
     * @return float|int
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function getVideoPrice(Request $request, $diff)
    {
        return $this->getProductsViews($request->input('product_ids')) * $diff * config('constants.view_cost');
    }
}
