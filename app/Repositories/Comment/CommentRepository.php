<?php

namespace App\Repositories\Comment;

use App\Enums\CommentStatusEnum;
use App\Models\Comment;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Kalnoy\Nestedset\Collection;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    /**
     * CommentRepository constructor.
     *
     * @param Comment $model
     */
    public function __construct(Comment $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $userId
     * @param $productId
     * @return Builder|Model|null|object
     */
    public function CommentOfUserByProductId($userId, $productId)
    {
        return $this->model->query()->where('user_id', $userId)->where('product_id', $productId)->first();
    }

    /**
     * @param $userId
     * @param $commentId
     * @return mixed
     */
    public function deleteByUserId($userId, $commentId)
    {
        return $this->model->query()->where('user_id', $userId)->where('id', $commentId)->delete();
    }

    /**
     * @param Request $request
     * @param array $sort
     * @param array $productIds
     * @return mixed
     */
    public function getRootComment(Request $request, array $sort, array $productIds)
    {
        $comment = $this->model->query();
        $comment = $comment->with('user.ratings', function ($query) use ($request, $productIds) {
            if ($request->has('package_id')) {
                $query->whereIn('product_id', $productIds);
            } else {
                $query->where('product_id', $request->input('product_id'));
            }
        });
        if ($sort["type"] == "mostReply")
            $comment = $comment->orderByDesc('reply');
        if ($sort["type"] == "newest")
            $comment = $comment->orderByDesc('id');
        if ($request->has('package_id'))
            $comment = $comment->whereIn('product_id', $productIds);
        else
            $comment = $comment->where('product_id', $request->input('product_id'));

        $comment->where('status', CommentStatusEnum::APPROVED()->value)->whereIsRoot();

        if ($sort["type"] == "me")
            $comment = $comment->where('user_id', $request->user()->id);

        if ($sort["limit"] == 0)
            $comment = $comment->get();
        else
            $comment = $comment->limit($sort["limit"])->get();

        return $comment;

    }

    /**
     * @inheritDoc
     */
    public function getCommentChildren($commentId): ?Collection
    {
        return $this->model->with('children')
            ->where('id', $commentId)
            ->firstOrFail()
            ->children;
    }

    /**
     * @inheritDoc
     */
    public function findCommentParent($commentId): ?Comment
    {
        return $this->model->with('parent')
            ->where('id', $commentId)
            ->firstOrFail()
            ->parent;
    }

    /**
     * @inheritDoc
     */
    public function getCommentDescendants($commentId): ?Collection
    {
        return $this->model->with('descendants')
            ->where('id', $commentId)
            ->firstOrFail()
            ->descendants->toTree();
    }

    /**
     * @inheritDoc
     */
    public function getCommentAncestors($commentId): ?Collection
    {
        return $this->model->with('ancestors')
            ->where('id', $commentId)
            ->firstOrFail()
            ->ancestors->toTree();
    }

    /**
     * @param $commentId
     * @return Builder|Model|object|null
     */
    public function showForAdmin($commentId)
    {
        return $this->model->query()->where('id', $commentId)->with('product')->first();
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request)
    {
        return $this->model->query()->with('product:id,title')->paginate($request->input('perPage'));
    }

    public function getDashboardInformation(Request $request)
    {
        $comment = $this->model->query()->with(['user:id,name','product:id,title']);
        if ($request->has('publisher_id'))
            $comment = $comment->whereHas('product', function ($query) use ($request) {
                $query->where('publisher_id', $request->input('publisher_id'));
            });
        $allComment=$comment->count();
        $newComment=$comment->where('status',CommentStatusEnum::PENDING()->value)->get();
        $newCommentCount=$newComment->count();
        return [
          'all_comment'=>$allComment,
          'new_comment'=>$newComment,
          'new_comment_count'=>$newCommentCount
        ];
    }
}
