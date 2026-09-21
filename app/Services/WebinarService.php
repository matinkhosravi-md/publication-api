<?php

namespace App\Services;

use App\Repositories\Webinar\WebinarRepositoryInterface;
use Illuminate\Http\Request;


class WebinarService extends BaseService
{
    public function __construct(WebinarRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function showAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    public function show(int $id)
    {
        return $this->repository->show($id);
    }
}
