<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 3:21 PM
 */

namespace App\Repositories\Transfer;



use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface TransferRepositoryInterface
{
    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function readAll(Request $request) : LengthAwarePaginator;

    /**
     * @param int $id
     * @return Model
     */
    public function show(int $id): Model;
}
