<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:15 PM
 */

namespace App\Repositories\Tax;


use App\Models\Tax;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TaxRepository extends BaseRepository implements TaxRepositoryInterface
{
    /**
     * TaxRepository constructor.
     * @param Tax $model
     */
    public function __construct(Tax $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator
    {
        return $this->model->query()->orderByDesc('id')->paginate($request->input('perPage'));
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): Model
    {
        return $this->model::query()->where('id', $id)->first();
    }
}
