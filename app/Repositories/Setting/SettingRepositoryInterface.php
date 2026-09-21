<?php

namespace App\Repositories\Setting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface SettingRepositoryInterface
{
    /**
     * @param string $platformType
     *
     * @return Model|null
     */
    public function findByPlatformType(string $platformType): Model;

    /**
     * @param array $attributes
     * @return Model|null
     */
    public function findSettingByType(array $attributes): Model;

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);

    /**
     * @param int $id
     * @return mixed
     */
    public function show(int $id);
}
