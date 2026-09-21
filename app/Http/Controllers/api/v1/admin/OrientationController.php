<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\field\DestroyFieldRequest;
use App\Http\Requests\admin\field\UpdateFieldRequest;
use App\Http\Requests\admin\orientation\DestroyOrientationRequest;
use App\Http\Requests\admin\orientation\ShowOrientationRequest;
use App\Http\Requests\admin\orientation\StoreOrientationRequest;
use App\Http\Requests\admin\orientation\UpdateOrientationRequest;
use App\Services\OrientationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Filesystem\Filesystem;
class OrientationController extends Controller
{
    protected $orientationService;

    public function __construct(OrientationService $orientationService)
    {
        $this->orientationService = $orientationService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return success('Orientation successfully indexed.', $this->orientationService->readAll());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreOrientationRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreOrientationRequest $request,Filesystem $filesystem)
    {
        $inputs = request()->only([
            'name',
            'meta_name'
        ]);
        if ($request->hasFile('file')){
            $inputs["icon"] = uploadFile($filesystem);
        }

        return success('Orientation successfully stored.', $this->orientationService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowOrientationRequest $request
     * @return Response
     */
    public function show(ShowOrientationRequest $request)
    {
        return success("Orientation with this id= {$request->input('orientation_id')} successfully showed", $this->orientationService->show(request('orientation_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateOrientationRequest $request
     * @return Response
     */
    public function update(UpdateOrientationRequest $request)
    {
        $inputs = request()->except('orientation_id');
        return success("Orientation with this id= {$request->input('orientation_id')} successfully updated", $this->orientationService->updateAndFetch(request('orientation_id'), $inputs));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyOrientationRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DestroyOrientationRequest $request)
    {
        return success("Orientation with this id= {$request->input('orientation_id')} successfully deleted",$this->orientationService->delete(request('orientation_id')));
    }
}
