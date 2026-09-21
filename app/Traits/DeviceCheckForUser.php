<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 6/19/2021
 * Time: 4:24 PM
 */

namespace App\Traits;


use App\Enums\StatusDeviceEnum;
use App\Services\DeviceService;
use App\Services\UserService;

trait DeviceCheckForUser
{

    /**
     * @param array $inputs
     * @return bool
     */
    public function checkDevice(array $inputs)
    {
        $activeDeviceCount = $this->activeDeviceCount($inputs['user_id']);
        $deviceCount = $this->deviceCount($inputs['user_id']);
        $existsDeviceId = $this->existsDeviceId($inputs['device_id']);
        if ($activeDeviceCount > 1 || $deviceCount > 2) {
            $this->deviceLimit($inputs['user_id']);
            return false;
        } else {
            if ($activeDeviceCount == 1 && $existsDeviceId == 1) {
                return true;
            }
            if ($activeDeviceCount == 0 && $existsDeviceId == 1) {
                $this->makeDeviceActive($inputs['device_id']);
                return true;
            }
            if ($activeDeviceCount == 1 && $existsDeviceId == 0) {
                $this->deviceLimit($inputs['user_id']);
                return false;
            }
            if ($activeDeviceCount == 0 && $existsDeviceId == 0) {
                return !!$this->createDevice($inputs);
            }
        }
    }

    public function deviceLimit(int $userId)
    {
        $userService = app()->make(UserService::class);
        return $userService->markDeviceLimitAsExpired($userId);
    }

    public function makeDeviceDisable(int $userId)
    {
        $deviceService = app()->make(DeviceService::class);
        return $deviceService->makeDeviceDisable($userId);
    }

    public function makeDeviceActive(string $deviceId)
    {
        $deviceService = app()->make(DeviceService::class);
        return $deviceService->makeDeviceActive($deviceId);
    }

    public function activeDeviceCount($userId)
    {
        $deviceService = app()->make(DeviceService::class);
        return $deviceService->checkActiveDeviceCount($userId);
    }

    public function existsDeviceId($deviceId)
    {
        $deviceService = app()->make(DeviceService::class);
        return $deviceService->checkDeviceId($deviceId);
    }

    public function createDevice($inputs)
    {
        $deviceService = app()->make(DeviceService::class);
        return $deviceService->create($inputs);
    }

    public function deviceCount($userId)
    {
        $deviceService = app()->make(DeviceService::class);
        return $deviceService->checkDeviceCount($userId);
    }

    public function makeDeviceLimitAsClean($userId)
    {
        $userService = app()->make(UserService::class);
        return $userService->markDeviceLimitAsClean($userId);
    }

}
