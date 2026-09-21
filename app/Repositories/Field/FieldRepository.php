<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 11:11 AM
 */

namespace App\Repositories\Field;


use App\Models\Field;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class FieldRepository extends BaseRepository implements FieldRepositoryInterface
{
    /**
     * FieldRepository constructor.
     *
     * @param Field $model
     */
    public function __construct(Field $model)
    {
        parent::__construct($model);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder[]|Collection
     */
    public function readAll(): Collection
    {
        return $this->model->query()->orderByDesc('id')->get();
    }

    /**
     * @param int $fieldId
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|null|object
     */
    public function readSingle(int $fieldId): Model
    {
        return $this->model->query()->select(['id','name'])->with(['user:id,name,phone,email','user.orientations:id,name'])->where('id', $fieldId)->first()->makeHidden(['user.pivot','user.subscription_time']);
    }

    /**
     * @return Field[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getAll(): Collection
    {
        return $this->model->query()->orderByDesc('id')->get();
    }

    /**
     * @param $id
     * @param array $inputs
     * @return mixed
     */
    public function fieldOrientation($id, array $inputs)
    {
        $sync = $this->find($id);
        return $sync->orientations()->sync($inputs);
    }

    /**
     * @param $id
     * @param array $inputs
     * @return mixed
     */
    public function fieldCategory($id, array $inputs)
    {
        $sync = $this->find($id);
        return $sync->categories()->syncWithoutDetaching($inputs);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function findRelatedCategory($id)
    {
        $field = $this->find($id);
        $category = $field->categories()->get()->pluck('id')->toArray();
        return $category;
    }
}
