<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/01/2022
 * Time: 11:08 AM
 */

namespace App\Repositories\Department;


interface DepartmentRepositoryInterface
{
    /**
     * @return mixed
     */
    public function readAll();

    /**
     * @param $departmentId
     * @return mixed
     */
    public function show($departmentId);


}