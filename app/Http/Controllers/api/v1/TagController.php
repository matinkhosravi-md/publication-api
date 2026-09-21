<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\ShowTagRequest;
use App\Services\TagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    protected $tagService;
    public function __construct(TagService $tagService)
    {
        $this->tagService=$tagService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Tag Index Successfully',$this->tagService->read($request));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowTagRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowTagRequest $request)
    {
        return success("Tag Show Successfully",$this->tagService->show($request->input('id')));
    }
}
