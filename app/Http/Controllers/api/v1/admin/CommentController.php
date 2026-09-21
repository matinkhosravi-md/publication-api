<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Enums\CommentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\comment\DeleteCommentRequest;
use App\Http\Requests\admin\comment\ShowCommentRequest;
use App\Http\Requests\admin\comment\StoreCommentRequest;
use App\Http\Requests\admin\comment\UpdateCommentRequest;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected $commentService;
    public function __construct(CommentService $commentService)
    {
        $this->commentService=$commentService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       return success('Comment Show Successful',$this->commentService->readAll($request));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowCommentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowCommentRequest $request)
    {
        return success('Comment Show Successful',$this->commentService->showForAdmin($request->input('comment_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCommentRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateCommentRequest $request)
    {
        $inputs=$request->only(['status']);
        $comment=$this->commentService->updateAndFetch($request->input('comment_id'),$inputs);
        if ($comment){
            return success('Comment Update successfully.',$comment);
        }else{
            return failed('An Unknown Error is Happened.');
        }
    }

    public function store(StoreCommentRequest $request)
    {
        $inputs = request()->only([
            'message',
            'product_id',
            'parent_id'
        ]);
        $inputs['status'] = CommentStatusEnum::APPROVED();
        $inputs['user_id'] = $request->user()->id;

        return success('Comment successfully created.', $this->commentService->create($inputs), 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteCommentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteCommentRequest $request)
    {
        $delete=$this->commentService->delete(request('id'));
        if ($delete){
            return success('Delete Comment Successfully',$delete);
        }else{
            return failed('An Unknown Error is happened');
        }
    }
}
