<?php

namespace App\Repositories\Webinar;

use App\Models\Webinar;
use App\Repositories\BaseRepository;
use Illuminate\Http\Request;

class WebinarRepository extends BaseRepository implements WebinarRepositoryInterface
{
    public function __construct(Webinar $model)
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
