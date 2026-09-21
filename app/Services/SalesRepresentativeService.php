<?php

namespace App\Services;

use App\Repositories\SalesRepresentative\SalesRepresentativeRepositoryInterface;
use Illuminate\Http\Request;

class SalesRepresentativeService extends BaseService
{

    public function __construct(SalesRepresentativeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function show(int $id)
    {
        return $this->repository->show($id);
    }


}
