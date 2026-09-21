<?php

namespace App\Services;


use App\Models\Creator;
use App\Repositories\Creator\CreatorRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Boolean;

class CreatorService extends BaseService
{
    /**
     * CreatorService constructor.
     *
     * @param CreatorRepositoryInterface $repository
     */
    public function __construct(CreatorRepositoryInterface $repository)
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
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id){
        return $this->repository->show($id);
    }

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key , string $type)
    {
        return $this->repository->search($key , $type);
    }
}
