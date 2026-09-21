<?php

namespace App\Repositories\Navbar;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface NavbarRepositoryInterface
{
    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator;


    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;

    public function getRootNavbars();

    public function getNavbarChildren(int $id);

    public function findNavbarParent(int $id);


}
