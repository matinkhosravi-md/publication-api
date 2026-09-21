<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 11:24 AM
 */

namespace App\Repositories\Mobile;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface MobileRepositoryInterface
{
    /**
     * @param string $page
     * @param int|null $categoryId
     * @return Collection
     */
    public function findBannerByPage(string $page ,int $categoryId = null): Collection;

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

    /**
     * @param $page
     * @param null $categoryId
     * @return mixed
     */
    public function deleteByPage($page, $categoryId = null);

}
