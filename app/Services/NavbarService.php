<?php

namespace App\Services;

use App\Repositories\Navbar\NavbarRepositoryInterface;
use Illuminate\Http\Request;

class NavbarService extends BaseService
{
    /**
     * @param NavbarRepositoryInterface $repository
     */
    public function __construct(NavbarRepositoryInterface $repository)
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

    public function getRootNavbars()
    {
        return $this->repository->getRootNavbars();
    }

    function getNavbarChildren($id)
    {
        return $this->repository->getNavbarChildren($id);
    }

    function findNavbarParent($id)
    {
        return $this->repository->findNavbarParent($id);
    }


}
