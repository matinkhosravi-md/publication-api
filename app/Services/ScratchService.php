<?php

namespace App\Services;

use App\Repositories\Scratch\ScratchRepositoryInterface;
use Illuminate\Http\Request;

class ScratchService extends BaseService
{
    /**
     * @param ScratchRepositoryInterface $repository
     */
    public function __construct(ScratchRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    public function show($scratchId)
    {
        return $this->repository->show($scratchId);
    }

    public function checkScratch($code)
    {
        return $this->repository->checkScratch($code);
    }

    public function activeProduct($code,$userId)
    {
        return $this->repository->activeProduct($code,$userId);
    }
}
