<?php

namespace App\Http\Controllers\api\v1;

use App\Enums\CommentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\DeleteCommentRequest;
use App\Http\Requests\Comment\ShowCommentRequest;
use App\Http\Requests\Comment\ShowSingleComment;
use App\Http\Requests\Comment\ShowSingleCommentRequest;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Services\CommentService;
use App\Traits\GetProductIds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use GetProductIds;
    /**
     * @var CommentService
     */
    private $commentService;

    /**
     * CommentController constructor.
     *
     * @param CommentService $commentService
     */
    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * @param StoreCommentRequest $request
     * @return JsonResponse
     */
    public function store(StoreCommentRequest $request)
    {
        $inputs = request()->only([
            'message',
            'product_id'
        ]);
        $inputs['status'] = CommentStatusEnum::PENDING();
        $inputs['user_id'] = $request->user()->id;

        return success('Comment successfully created.', $this->commentService->create($inputs), 200);
    }

    /**
     * @param ShowCommentRequest $request
     * @return JsonResponse
     */
    public function show(ShowCommentRequest $request)
    {
        $productIds = [];
        if ($request->has('package_id')) {
            $productIds = $this->getProductIdsFromPackageId($request->input('package_id'));
        }
        $sort["limit"] = 0;
        $sort["type"] = 'newest';
        if ($request->has('limit'))
            $sort["limit"] = $request->input('limit');
        if ($request->has('type'))
            $sort["type"] = $request->input('type');
        $comments = $this->commentService->show($request, $sort, $productIds);
        return success('Comment Successfully Showed', $comments);
    }

    /**
     * @param ShowSingleCommentRequest $request
     * @return JsonResponse
     */
    public function showSingleByUserId(ShowSingleCommentRequest $request)
    {
        return success('Comment Of This Product For User', $this->commentService->showCommentOfUserByProductId($request->user()->id, $request->input('product_id')));
    }

    public function showSingle(ShowSingleComment $request)
    {
        return success('Comment Show Successfully', $this->commentService->showSingle($request->input('comment_id')));
    }

    /**
     * @param DeleteCommentRequest $request
     * @return JsonResponse
     */
    public function delete(DeleteCommentRequest $request)
    {
        if ($this->commentService->deleteByUserId($request->user()->id, $request->input('comment_id'))) {
            return success('Comment Deleted Successfully');
        } else {
            return failed('Comment Is Not For This User Or Is Not Exists In Comments');
        }
    }

    /**
     * Get all root categories
     *
     * @param ShowCommentRequest $request
     * @return JsonResponse
     */
    public function roots(ShowCommentRequest $request)
    {
        $limit = 0;
        if ($request->has('limit'))
            $limit = $request->input('limit');
        return success('Root Comment list.', $this->commentService->getRootComment($request, $limit));
    }

    /**
     * Get direct children by category slug
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function children(Request $request)
    {
        return success('Category children.', $this->commentService->getCommentChildren($request->input('comment_id')));
    }

    /**
     * Get direct parent by category slug
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function parent(Request $request)
    {
        return success('Category parent.', $this->commentService->findCommentParent($request->input('comment_id')));
    }

    /**
     * Get descendants by category slug
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function descendants(Request $request)
    {
        return success('Category descendants.', $this->commentService->getCommentDescendants($request->input('comment_id')));
    }

    /**
     * Get ancestors by category slug
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function ancestors(Request $request)
    {
        return success('Category ancestors.', $this->commentService->getCommentAncestors($request->input('comment_id')));
    }
}
