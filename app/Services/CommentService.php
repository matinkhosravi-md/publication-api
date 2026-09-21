<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\Comment\CommentRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Kalnoy\Nestedset\Collection;

class CommentService extends BaseService
{

    /**
     * CommentService constructor.
     *
     * @param CommentRepositoryInterface $repository
     */
    public function __construct(CommentRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @param array $sort
     * @param array $productIds
     * @return mixed
     */
    public function show(Request $request, array $sort,array $productIds)
    {
        return $this->repository->getRootComment($request, $sort,$productIds);
    }

    public function showForAdmin($commentId)
    {
        return $this->repository->showForAdmin($commentId);
    }

    /**
     * @param $userId
     * @param $productId
     * @return mixed
     */
    public function showCommentOfUserByProductId($userId, $productId)
    {
        return $this->repository->CommentOfUserByProductId($userId, $productId);
    }

    /**
     * @param $userId
     * @param $commentId
     * @return mixed
     */
    public function deleteByUserId($userId, $commentId)
    {
        return $this->repository->deleteByUserId($userId, $commentId);
    }

    /**
     * @param $commentId
     * @return mixed
     */
    public function showSingle($commentId)
    {
        return $this->repository->showSingle($commentId);
    }

    /**
     * @param Request $request
     * @param $limit
     * @return Collection
     */
    public function getRootComment(Request $request,$limit): Collection
    {
        return $this->repository->getRootComment($request,$limit);
    }

    /**
     * @param int $commentId
     * @return Collection|null
     */
    public function getCommentChildren(int $commentId): ?Collection
    {
        return $this->repository->getCommentChildren($commentId);
    }

    /**
     * @param int $commentId
     * @return Comment|null
     */
    public function findCommentParent(int $commentId): ?Comment
    {
        return $this->repository->findCommentParent($commentId);
    }

    /**
     * @param int $commentId
     * @return Collection|null
     */
    public function getCommentDescendants(int $commentId): ?Collection
    {
        return $this->repository->getCommentDescendants($commentId);
    }

    /**
     * @param int $commentId
     * @return Collection|null
     */
    public function getCommentAncestors(int $commentId): ?Collection
    {
        return $this->repository->getCommentAncestors($commentId);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readAll(Request $request)
    {
        return $this->repository->readAll($request);
    }

    public function getDashboardInformation(Request $request)
    {
        return $this->repository->getDashboardInformation($request);
    }
}
