<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\annotation\DestroyAnnotationRequest;
use App\Http\Requests\annotation\IndexAnnotationRequest;
use App\Http\Requests\annotation\ShowAnnotationRequest;
use App\Http\Requests\annotation\StoreAnnotationRequest;
use App\Http\Requests\annotation\UpdateAnnotationRequest;
use App\Models\Annotation;
use App\Services\AnnotationService;
use Illuminate\Http\Request;

class AnnotationController extends Controller
{
    private $annotationService;

    /**
     * UserController constructor.
     * @param AnnotationService $annotationService
     */

    public function __construct(AnnotationService $annotationService)
    {
        $this->annotationService = $annotationService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexAnnotationRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexAnnotationRequest $request)
    {
        return success('Annotation Index Successfully', $this->annotationService->readByEpisodeId($request->input('episode_id'), $request->user()->id));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAnnotationRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAnnotationRequest $request)
    {
        $inputs = $request->all();
        $inputs["user_id"]=$request->user()->id;
        return success('یادداشت شما با موفقیت ذخیره شد', $this->annotationService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowAnnotationRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowAnnotationRequest $request)
    {
        return success('یادداشت شما با موفقیت نمایش داده شد', $this->annotationService->show($request->input('annotation_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAnnotationRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAnnotationRequest $request)
    {
        $inputs = $request->except('annotation_id');
        $update = $this->annotationService->updateAndFetch($request->input('annotation_id'), $inputs);
        if ($update)
            return success('یادداشت شما با موفقیت به روز شد', $update);
        else
            return failed('An Unknown Error Is Happened');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAnnotationRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DestroyAnnotationRequest $request)
    {
        $delete = $this->annotationService->delete($request->input('annotation_id'));
        if ($delete)
            return success('یادداشت شما با موفقیت حذف شد', $delete);
        else
            return failed('An Unknown Error Is Happened');
    }
}
