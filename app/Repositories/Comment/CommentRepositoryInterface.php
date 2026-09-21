<?php

namespace App\Repositories\Comment;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Kalnoy\Nestedset\Collection;

interface CommentRepositoryInterface
{


    /**
     * @param $userId
     * @param $productId
     * @return mixed
     */
    public function CommentOfUserByProductId($userId, $productId);

    /**
     * @param $userId
     * @param $commentId
     * @return mixed
     */
    public function deleteByUserId($userId, $commentId);

    /**
     * @param Request $request
     * @param array $sort
     * @param array $productIds
     * @return mixed
     */
    public function getRootComment(Request $request, array $sort,array $productIds);

    /**
     * @param $commentId
     * @return Collection|null
     */
    public function getCommentChildren($commentId): ?Collection;

    /**
     * @param $commentId
     * @return Comment|null
     */
    public function findCommentParent($commentId): ?Comment;

    /**
     * @param $commentId
     * @return Collection|null
     */
    public function getCommentDescendants($commentId): ?Collection;

    /**
     * @param $commentId
     * @return Collection|null
     */
    public function getCommentAncestors($commentId): ?Collection;

    /**
     * @param $commentId
     * @return mixed
     */
    public function showForAdmin($commentId);
}
