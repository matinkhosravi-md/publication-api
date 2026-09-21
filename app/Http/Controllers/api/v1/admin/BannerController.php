<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\banner\CreateBannerRequest;
use App\Http\Requests\admin\banner\DeleteBannerRequest;
use App\Http\Requests\admin\banner\ShowBannerRequest;
use App\Http\Requests\admin\banner\UpdateBannerRequest;
use App\Services\MobileService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    protected $mobileService;

    public function __construct(MobileService $mobileService)
    {
        $this->mobileService = $mobileService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Banner Show Successfully', $this->mobileService->readAll($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CreateBannerRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function store(CreateBannerRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->except(['file']);
        if ($request->input('page') == 'homepage_secondBanner' || $request->input('page') == 'category_specific')
            $this->mobileService->deleteByPage($request->input('page'), $request->input('category_id'));
        $folder = 'banner';
        $inputs["image"] = uploadFile($filesystem, $folder);
        $banner = $this->mobileService->create($inputs);
        if ($banner) {
            return success('Banner Create Successfully', $banner);
        } else {
            return failed('An Unknown Error Happened', 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowBannerRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowBannerRequest $request)
    {
        return success('banner show successfully', $this->mobileService->show($request->input('banner_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBannerRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBannerRequest $request, Filesystem $filesystem)
    {
        $inputs = $request->except(['banner_id', 'file']);
        if ($request->has('file'))
            $inputs["image"] = uploadFile($filesystem);
        return success('Banner update Successfully', $this->mobileService->updateAndFetch($request->input('banner_id'), $inputs));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteBannerRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteBannerRequest $request)
    {
        return success('banner Deleted successfully', $this->mobileService->delete($request->input('banner_id')));
    }
}
