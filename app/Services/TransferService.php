<?php

namespace App\Services;


use App\Models\Transfer;
use App\Repositories\Transfer\TransferRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TransferService extends BaseService
{

    /**
     * TransferService constructor.
     * @param TransferRepositoryInterface $repository
     */
    public function __construct(TransferRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function read(Request $request)
    {
        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->repository->show($id);
    }

}
