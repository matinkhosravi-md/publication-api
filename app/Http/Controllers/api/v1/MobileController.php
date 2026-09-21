<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mobile\CheckForUpdateRequest;
use App\Http\Requests\Mobile\ShowBannerRequest;
use App\Http\Requests\Mobile\ShowSettingRequest;
use App\Services\MobileService;
use App\Services\SettingService;
use App\Traits\DeviceCheckForUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MobileController extends Controller
{
    use DeviceCheckForUser;
    /**
     * @var SettingService
     */
    private $settingService;
    private $mobileService;

    /**
     * MobileController constructor.
     *
     * @param SettingService $settingService
     * @param MobileService $mobileService
     */
    public function __construct(SettingService $settingService, MobileService $mobileService)
    {
        $this->settingService = $settingService;
        $this->mobileService = $mobileService;

    }

    /**
     * @param CheckForUpdateRequest $request
     *
     * @return JsonResponse
     */
    public function checkForUpdate(CheckForUpdateRequest $request)
    {
        $platformType = $request->get('type');

        $setting = $this->settingService->findByPlatformType($platformType);

        return success('Mobile application Route Navigation and Force Update.', [
            'latest_version' => $setting->setting_value['current_version'],
            'critical' => $setting->setting_value['critical'],
            'has_profile' => auth()->user()->has_profile,
            'phone_number_verified_at' => auth()->user()->phone_number_verified_at,
            'device_limit' => auth()->user()->device_limit
        ]);
    }

    /**
     * @param ShowSettingRequest $request
     * @return JsonResponse
     */
    public function showSetting(ShowSettingRequest $request)
    {
        $inputs = $request->only([
            'type',
            'setting_key'
        ]);

        $setting = $this->settingService->findSettingByType($inputs);

        return success('Setting Show Successfully By Your Requested Type.', $setting);
    }

    /**
     * @param ShowBannerRequest $request
     * @return JsonResponse
     */
    public function showBanner(ShowBannerRequest $request)
    {
        if ($request->has('category_id'))
            $categoryId = $request->input('category_id');
        else
            $categoryId=null;
        $banner = $this->mobileService->findBannerByPage($request->input('page'),$categoryId);
        return success('Banner Show Successfully By Your Requested Page.', $banner);
    }

//
//    /**
//     * @param Request $request
//     */
//    public function showFooter(ShowFooter $request){
//        $footer = $this->mobileService->showFooter();
//        return success('Footer Show Successfully.', $footer);
//    }
}
