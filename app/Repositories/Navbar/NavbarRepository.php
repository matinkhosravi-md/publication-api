<?php

namespace App\Repositories\Navbar;

use App\Models\Navbar;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use  Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NavbarRepository extends BaseRepository implements NavbarRepositoryInterface
{
    /**
     * @param Navbar $model
     */
    public function __construct(Navbar $model)
    {
        parent::__construct($model);
    }

    public function readAll(Request $request): LengthAwarePaginator
    {
        return $this->model->query()->paginate();
    }

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model
    {
        return $this->model->query()->where('id', $id)->first();
    }

    public function getRootNavbars()
    {
        return $this->model->whereIsRoot()->get();
    }

    public function getNavbarChildren(int $id)
    {
        return $this->model->with('children')
            ->where('id', $id)
            ->firstOrFail()
            ->children;
    }

    public function findNavbarParent(int $id)
    {
        return $this->model->with('parent')
            ->where('id', $id)
            ->firstOrFail()
            ->parent;
    }

}
