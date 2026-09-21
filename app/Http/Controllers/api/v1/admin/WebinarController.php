<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webinar\DeleteWebinarRequest;
use App\Http\Requests\Webinar\ShowWebinarRequest;
use App\Http\Requests\Webinar\StoreWebinarRequest;
use App\Http\Requests\Webinar\UpdateWebinarRequest;
use App\Services\WebinarService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebinarController extends Controller
{
    protected $webinarService;

    public function __construct(WebinarService $webinarService)
    {
        $this->webinarService = $webinarService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $webinars = $this->webinarService->showAll($request);
        return success("وبینارها با موفقیت نمایش داده شدند.", $webinars);
    }

    /**
     * @param ShowWebinarRequest $request
     * @return JsonResponse
     */
    public function show(ShowWebinarRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $webinar = $this->webinarService->show($id);
        return success("وبینار با موفقیت نمایش داده شد.", $webinar);
    }

    /**
     * @param StoreWebinarRequest $request
     * @return JsonResponse
     */
    public function store(StoreWebinarRequest $request, Filesystem $filesystem): JsonResponse
    {
        $inputs = $request->except(['file']);
        if ($request->has('file'))
            $inputs["image"] = uploadFile($filesystem);
        $webinar = $this->webinarService->create($inputs);
        return success("وبینار با موفقیت ذخیره شد.", $webinar);
    }

    /**
     * @param UpdateWebinarRequest $request
     * @return JsonResponse
     */
    public function update(UpdateWebinarRequest $request, Filesystem $filesystem): JsonResponse
    {
        $inputs = $request->except(['id','file']);
        if ($request->has('file'))
            $inputs["image"] = uploadFile($filesystem);
        $webinar = $this->webinarService->updateAndFetch($request->input('id'), $inputs);
        return success("وبینار با موفقیت به روز رسانی شد.", $webinar);

    }

    /**
     * @param DeleteWebinarRequest $request
     * @return JsonResponse
     */
    public function destroy(DeleteWebinarRequest $request): JsonResponse
    {
        $id = $request->input('id');
        $webinar = $this->webinarService->delete($id);
        return success("وبینار با موفقیت حذف شد.", $webinar);
    }
}
