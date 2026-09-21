<?php

namespace App\Repositories\Setting;

use App\Models\Setting;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    /**
     * SettingRepository constructor.
     *
     * @param Setting $model
     */
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritDoc
     */
    public function findByPlatformType(string $platformType): Model
    {
        return $this->model->query()->where('setting_key', $platformType)->firstOrFail();
    }

    public function findSettingByType(array $attributes): Model
    {
        return $this->model->query()->where($attributes)->firstOrFail();
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request)
    {
        $settings = $this->model->query()->orderByDesc('id');
        if ($request->has('page'))
            return $settings->paginate($request->perPage, '*', '', $request->page);
        return $settings->paginate(0);
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id)
    {
        return $this->model->query()->where('id', $id)->first();
    }
}
