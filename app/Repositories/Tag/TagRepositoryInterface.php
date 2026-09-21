<?php

namespace App\Repositories\Tag;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface TagRepositoryInterface
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request);

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;

     /*
     * @return Collection
     */
    public function showTrend(): Collection;

    /**
     * @param $id
     * @param $type
     * @return mixed
     */
    public function searchProductByTrend($id,$type);

}
