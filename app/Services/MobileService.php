<?php

namespace App\Services;


use App\Enums\StatusBannerEnum;
use App\Models\Banner;
use App\Repositories\Mobile\MobileRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class MobileService extends BaseService
{
    /**
     * MobileService constructor.
     *
     * @param MobileRepositoryInterface $repository
     */
    public function __construct(MobileRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param string $page
     *
     * @param int|null $categoryId
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|Model|null
     */
    public function findBannerByPage(string $page, int $categoryId = null)
    {
        return $this->repository->findBannerByPage($page, $categoryId);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id)
    {
        return $this->repository->show($id);
    }

    /**
     * @param $page
     * @param $categoryId
     * @return mixed
     */
    public function deleteByPage($page, $categoryId)
    {
        return $this->repository->deleteByPage($page,$categoryId);
    }

    /**
     * @return mixed
     */
    public function showFooter()
    {
        return $this->repository->showFooter();
    }
}
