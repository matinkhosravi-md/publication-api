<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\tag\DeleteTagRequest;
use App\Http\Requests\admin\tag\ShowTagRequest;
use App\Http\Requests\admin\tag\StoreTagRequest;
use App\Http\Requests\admin\tag\UpdateTagRequest;
use App\Services\TagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    private $tagService;

    /**
     * UserController constructor.
     * @param TagService $tagService
     */

    public function __construct(TagService $tagService)
    {
        $this->tagService = $tagService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Tag Show Successfully', $this->tagService->read($request));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreTagRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTagRequest $request)
    {
        $inputs = $request->all();
        return success('Tag Create Successfully', $this->tagService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowTagRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowTagRequest $request)
    {
        return success('Tag Show Successfully', $this->tagService->show($request->input('tag_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTagRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTagRequest $request)
    {
        $inputs = $request->except('tag_id');
        $update = $this->tagService->updateAndFetch($request->input('tag_id'), $inputs);
        if ($update) {
            return success('Tag Update Successfully', $update);
        } else {
            return failed('An unknown error occurred while Update the Tag.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteTagRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DeleteTagRequest $request)
    {
        $delete = $this->tagService->delete($request->input('tag_id'));
        if ($delete) {
            return success('Delete Tag Successfully', $delete);
        } else {
            return failed('An unknown error occurred while Create the Address.', 500);
        }
    }
}
