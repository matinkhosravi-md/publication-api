<?php

namespace App\Services;


use App\Repositories\Tag\TagRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TagService extends BaseService
{

    /**
     * TagService constructor.
     * @param TagRepositoryInterface $repository
     */
    public function __construct(TagRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator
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

    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key , string $type)
    {
        return $this->repository->search($key , $type);
    }

    /**
     * @return mixed
     */
    public function showTrend()
    {
        return $this->repository->showTrend();
    }

    /**
     * @param $id
     * @param $type
     * @return mixed
     */
    public function searchProductByTrend($id, $type)
    {
        return $this->repository->searchProductByTrend($id,$type);
    }
}
