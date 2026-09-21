<?php

namespace App\Repositories\Creator;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface CreatorRepositoryInterface
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);

    /**
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function show(int $id): Model;

}
