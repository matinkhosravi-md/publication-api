<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/01/2022
 * Time: 11:08 AM
 */

namespace App\Repositories\Department;


use App\Models\Department;
use App\Repositories\BaseRepository;

class DepartmentRepository extends BaseRepository implements DepartmentRepositoryInterface
{
    public function __construct(Department $model)
    {
        parent::__construct($model);
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll()
    {
        return $this->model->query()->paginate();
    }

    /**
     * @param $departmentId
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|mixed|object|null
     */
    public function show($departmentId)
    {
        return $this->model->query()->where('id',$departmentId)->first();
    }
}