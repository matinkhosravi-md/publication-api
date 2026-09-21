<?php

namespace App\Services;

use App\Repositories\Coworker\CoworkerRepositoryInterface;
use Illuminate\Http\Request;

class CoworkerService extends BaseService
{
    /**
     * @param CoworkerRepositoryInterface $repository
     */
    public function __construct(CoworkerRepositoryInterface $repository)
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
