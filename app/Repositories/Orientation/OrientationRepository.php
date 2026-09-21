<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 11:47 AM
 */

namespace App\Repositories\Orientation;


use App\Models\Orientation;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class OrientationRepository extends BaseRepository implements OrientationRepositoryInterface
{
    /**
     * FieldRepository constructor.
     *
     * @param Orientation $model
     */
    public function __construct(Orientation $model)
    {
        parent::__construct($model);
    }

    public function deleteByUserId(int $userId): bool
    {
        return $this->model->query()
            ->where('user_id', $userId)
            ->delete();
    }

    /**
     * @return Collection
     */
    public function readAll(): Collection
    {
        return $this->model->query()->orderByDesc('id')->get();
    }

    /**
     * @param int $orientationId
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function show(int $orientationId): Model
    {
        return $this->model->query()->where('id', $orientationId)->first();
    }
}
