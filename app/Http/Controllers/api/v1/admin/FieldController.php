<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\field\DestroyFieldRequest;
use App\Http\Requests\admin\field\ShowFieldRequest;
use App\Http\Requests\admin\field\StoreFieldRequest;
use App\Http\Requests\admin\field\UpdateFieldRequest;
use App\Http\Requests\field\FieldCategoryRequest;
use App\Http\Requests\field\FieldOrientationRequest;
use App\Services\FieldService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FieldController extends Controller
{
    protected $fieldService;

    public function __construct(FieldService $fieldService)
    {
        $this->fieldService = $fieldService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return success('Field successfully indexed.', $this->fieldService->getAll());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreFieldRequest $request
     * @param Filesystem $filesystem
     * @return JsonResponse
     */
    public function store(StoreFieldRequest $request, Filesystem $filesystem): JsonResponse
    {
        $inputs = request()->only([
            'name',
            'meta_name'
        ]);
        if ($request->hasFile('file')) {
            $inputs["icon"] = uploadFile($filesystem);
        }
        return success('Field successfully stored.', $this->fieldService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowFieldRequest $request
     * @return JsonResponse
     */
    public function show(ShowFieldRequest $request):JsonResponse
    {
        return success("Field with this id= {$request->input('field_id')} successfully showed", $this->fieldService->readSingle(request('field_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateFieldRequest $request
     * @return JsonResponse
     */
    public function update(UpdateFieldRequest $request ,Filesystem $filesystem) : JsonResponse
    {
        $inputs = request()->except(['field_id','file']);
        if ($request->hasFile('file')) {
            $inputs["icon"] = uploadFile($filesystem);
        }
        return success("Field with this id= {$request->input('field_id')} successfully updated", $this->fieldService->updateAndFetch(request('field_id'), $inputs));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyFieldRequest $request
     * @return JsonResponse
     */
    public function destroy(DestroyFieldRequest $request): JsonResponse
    {
        return success("Field with this id = {$request->input('field_id')} successfully deleted", $this->fieldService->delete(request('field_id')));
    }

    public function fieldOrientation(FieldOrientationRequest $request): JsonResponse
    {
        $inputs = $request->input([
            'orientation_id'
        ]);
        $sync = $this->fieldService->fieldOrientation(request('field_id'), $inputs);
        if ($sync) {
            return success('Choose Field and Orientation successfully completed.', $sync);
        }
        return failed('An unknown error occurred while Choose the Field.', 500);
    }

    public function fieldCategory(FieldCategoryRequest $request): JsonResponse
    {
        $inputs = $request->input([
            'category_id'
        ]);
        $sync = $this->fieldService->fieldCategory($request->input('field_id'), $inputs);
        if ($sync) {
            return success('Choose Field and Category successfully completed.', $sync);
        }
        return failed('An unknown error occurred while Choose the Field.', 500);
    }
}
