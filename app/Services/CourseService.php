<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 5/25/2021
 * Time: 1:43 PM
 */

namespace App\Services;


use App\Repositories\Course\CourseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CourseService extends BaseService
{

    /**
     * CourseService constructor.
     * @param CourseRepositoryInterface $repository
     */
    public function __construct(CourseRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }




    /**
     * @param int $id
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll($id)
    {
        return $this->repository->readAll($id);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->repository->show($id);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function indexCourseWithoutProductId(Request $request)
    {
        return $this->repository->indexCourseWithoutProductId($request);
    }

    /**
     * @param $productId
     * @return mixed
     */
    public function getCourseOfProduct($productId)
    {
        return $this->repository->getCourseOfProduct($productId);
    }
}
