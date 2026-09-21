<?php

namespace App\Repositories\Course;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface CourseRepositoryInterface
{
    /**
     * @param int $id
     * @return Collection
     */
    public function readAll(int $id): Collection;

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id): Model;

    /**
     * @param Request $request
     * @return mixed
     */
    public function indexCourseWithoutProductId(Request $request);

    /**
     * @param $productId
     * @return mixed
     */
    public function getCourseOfProduct($productId);
}
