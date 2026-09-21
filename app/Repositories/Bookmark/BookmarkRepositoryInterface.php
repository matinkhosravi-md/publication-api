<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 10:12 AM
 */

namespace App\Repositories\Bookmark;


interface BookmarkRepositoryInterface
{
    /**
     * @param string $type
     * @param int $userId
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function show(string $type,int $userId): \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    /**
     * @param $input
     * @return mixed
     */
    public function thereIsBookmarkForThisUserAndProductBefore($input);

    /**
     * @param $input
     * @return mixed
     */
    public function deleteByProductId($input);

    /**
     * @param $userId
     * @param $type
     * @return mixed
     */
    public function countBookmarkByTypeOfUser($userId, $type);


}
