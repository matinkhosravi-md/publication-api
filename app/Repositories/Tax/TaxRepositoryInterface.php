<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:16 PM
 */

namespace App\Repositories\Tax;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface TaxRepositoryInterface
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


}
