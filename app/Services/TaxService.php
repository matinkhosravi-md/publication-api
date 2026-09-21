<?php

namespace App\Services;


use App\Models\Tax;
use App\Repositories\Tax\TaxRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TaxService extends BaseService
{
    /**
     * TaxService constructor.
     * @param TaxRepositoryInterface $repository
     */
    public function __construct(TaxRepositoryInterface $repository)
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
