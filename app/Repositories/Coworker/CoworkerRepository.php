<?php
namespace App\Repositories\Coworker;
use App\Repositories\BaseRepository;
use Illuminate\http\Request;
use App\Models\Coworker;

class CoworkerRepository extends BaseRepository implements CoworkerRepositoryInterface
{

    /**
     * @param Coworker $model
     */
    public function __construct(Coworker $model)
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
