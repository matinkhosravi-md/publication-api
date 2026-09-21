<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/01/2022
 * Time: 11:06 AM
 */

namespace App\Services;


use App\Repositories\Department\DepartmentRepositoryInterface;

class DepartmentService extends BaseService
{
    public function __construct(DepartmentRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @return mixed
     */
    public function readAll()
    {
        return $this->repository->readAll();
    }

    /**
     * @param $departmentId
     * @return mixed
     */
    public function show($departmentId)
    {
        return $this->repository->show($departmentId);
    }
}