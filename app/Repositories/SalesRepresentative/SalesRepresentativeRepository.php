<?php

namespace App\Repositories\SalesRepresentative;

use App\Models\SalesRepresentative;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;

class SalesRepresentativeRepository extends BaseRepository implements SalesRepresentativeRepositoryInterface
{

    /**
     * @param SalesRepresentative $model
     */
    public function __construct(SalesRepresentative $model)
    {
        parent::__construct($model);
    }

    public function readAll(Request $request)
    {
        return $this->model->query()->paginate();
    }

    public function show(int $id)
    {
        return $this->model->query()->where('id', $id)->first();
    }

}
