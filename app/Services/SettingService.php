<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\Setting\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SettingService extends BaseService
{

    /**
     * SettingService constructor.
     *
     * @param SettingRepositoryInterface $repository
     */
    public function __construct(SettingRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param string $platformType
     *
     * @return Model|null
     */
    public function findByPlatformType(string $platformType): ?Model
    {
        $platformType = $platformType . '_version';

        return $this->repository->findByPlatformType($platformType);
    }

    public function findSettingByType(array $attributes): ?Model
    {
        return $this->repository->findSettingByType($attributes);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function read(Request $request)
    {
        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id)
    {
        return $this->repository->show($id);
    }
}
