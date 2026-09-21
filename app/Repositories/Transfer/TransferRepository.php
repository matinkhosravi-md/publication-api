<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:21 PM
 */

namespace App\Repositories\Transfer;


use App\Enums\StatusTransferEnum;
use App\Models\Transfer;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TransferRepository extends BaseRepository implements TransferRepositoryInterface
{
    /**
     * TransferRepository constructor.
     * @param Transfer $model
     */
    public function __construct(Transfer $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator
    {
         return $this->model->query()->orderByDesc('id')-> where('status',StatusTransferEnum::ENABLE()->value)->paginate($request->input('perPage'));

    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): Model
    {
        return $this->model->query()->where('id', $id)->first();
    }
}
