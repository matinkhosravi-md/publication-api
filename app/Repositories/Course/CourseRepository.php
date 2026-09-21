<?php

namespace App\Repositories\Course;

use App\Models\Course;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CourseRepository extends BaseRepository implements CourseRepositoryInterface
{
    /**
     * CourseRepository constructor.
     *
     * @param Course $model
     */
    public function __construct(Course $model)
    {
        parent::__construct($model);
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function readAll(int $id): Collection
    {
        return $this->model->query()
            ->whereHas('products', function ($query) use ($id) {
                $query->where('product_id', $id);
            })
            ->orderBy('id')->get();
    }


    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public
    function show(int $id): Model
    {
        return $this->model->with(['episodes'])->where('id', $id)->first();
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public
    function indexCourseWithoutProductId(Request $request)
    {
        $courses = $this->model->query()->with('products:id,title');
        if ($request->input('all') == false)
            $courses = $courses->paginate($request->input('perPage'));
        else
            $courses = $courses->get();
        return $courses;
    }

    /**
     * @param $productId
     * @return mixed
     */
    public
    function getCourseOfProduct($productId)
    {
        return $this->model->query()
            ->whereHas('products', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->first()->id;
    }
}
