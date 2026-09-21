<?php

namespace App\Repositories\Creator;

use App\Enums\ProductStatusEnum;
use App\Models\Creator;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CreatorRepository extends BaseRepository implements CreatorRepositoryInterface
{
    /**
     * CourseRepository constructor.
     *
     * @param Creator $model
     */
    public function __construct(Creator $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request)
    {
        $query = $this->model->query();

        if ($request->has('q') && !empty($request->get('q'))) {
            $searchTerm = "%{$request->get('q')}%";
            
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', $searchTerm)
                  ->orWhere('academic_rank', 'LIKE', $searchTerm)
                  ->orWhere('field_of_study', 'LIKE', $searchTerm)
                  ->orWhere('teaching_university', 'LIKE', $searchTerm);
            });
        }

        if ($request->input('all') == true) {
            return $query->orderByDesc('id')->get();
        }

        return $query->orderByDesc('id')->paginate($request->input('perPage') ?? 15);
    }

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model
    {
        return $this->model->with('products')->where('id', $id)->first();
    }
}
