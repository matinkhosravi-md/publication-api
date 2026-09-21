<?php

namespace App\Services;


use App\Enums\BookmarkTypeEnum;
use App\Enums\ProductTypeEnum;
use App\Models\Bookmark;
use App\Repositories\Bookmark\BookmarkRepositoryInterface;
use Illuminate\Http\Request;

class BookmarkService extends BaseService
{

    public function __construct(BookmarkRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param string $type
     * @param int $userId
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function show(string $type,int $userId): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->show($type,$userId);
    }

    /**
     * @param $inputs
     * @return mixed
     */
    public function thereIsBookmarkForThisUserAndProductBefore($inputs)
    {
        return $this->repository->thereIsBookmarkForThisUserAndProductBefore($inputs);
    }

    /**
     * @param $input
     * @return mixed
     */
    public function deleteByProductId($input)
    {
        return $this->repository->deleteByProductId($input);
    }

    /**
     * @param $userId
     * @return array
     */
    public function countBookmarkByType($userId)
    {
        $array = array();
        foreach (BookmarkTypeEnum::toValues() as $value) {
            $array[$value] = $this->repository->countBookmarkByTypeOfUser($userId, $value);
        }
        return $array;
    }

    public function getDashboardInformation(Request $request)
    {
        return $this->repository->getDashboardInformation($request);
    }
}