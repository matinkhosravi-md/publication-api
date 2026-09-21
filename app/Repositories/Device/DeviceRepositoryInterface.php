<?php

namespace App\Repositories\Device;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface DeviceRepositoryInterface
{
    /**
     * @param int $id
     * @param $userId
     * @return Model|null
     */
    public function show(int $id, $userId): ?Model;

    /**
     * @param int $id
     * @return int
     */
    public function checkActiveDeviceCount(int $id):int ;

    /**
     * @param string $deviceId
     * @return int
     */
    public function checkDeviceId(string $deviceId): int;

    /**
     * @param int $userId
     * @return bool
     */
    public function makeDeviceDisable(int $userId):bool;

    /**
     * @param array $userId
     * @return mixed
     */
    public function getFcmToken(array $userId);

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);

    /**
     * @param $userId
     * @return mixed
     */
    public function checkDeviceCount($userId);

    public function makeDeviceActive(string $deviceId): bool;


}
