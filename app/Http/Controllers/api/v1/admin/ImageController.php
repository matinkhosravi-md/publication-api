<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Image\DeleteImageRequest;
use App\Http\Requests\admin\Image\ShowImageRequest;
use App\Http\Requests\admin\Image\StoreBase64ImageRequest;
use App\Http\Requests\admin\Image\StoreImageRequest;
use App\Http\Requests\admin\Image\SyncImageRequest;
use App\Http\Requests\admin\Image\UpdateImageRequest;
use App\Services\ImageService;
use App\Traits\ImageSyncWithEntities;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    use ImageSyncWithEntities;

    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Show all the images Successfully', $this->imageService->readAll($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreImageRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreImageRequest $request, Filesystem $filesystem)
    {
        $attribute = resizeImage($request, $filesystem);
        $store = $this->imageService->create($attribute);
        if ($store != null)
            return success('Images Store Completely', $store);
        else
            return failed('An Unknown Error Is Happened');

    }


    public function storeBase64(StoreBase64ImageRequest $request)
    {
	    $images = array();
        $image = $request->input('image');
        $attribute = resizeImageBase64($image);
        $store = $this->imageService->create($attribute);
        if ($store != null)
            return success('Images Store Completely', $store);
        else
            return failed('An Unknown Error Is Happened');

    }

    /**
     * Display the specified resource.
     *
     * @param ShowImageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowImageRequest $request)
    {
        return success('Show the images Successfully', $this->imageService->show($request->input('image_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateImageRequest $request
     * @param Filesystem $filesystem
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateImageRequest $request, Filesystem $filesystem)
    {
        $input = getDetailsOfImage($request);
        $input["path"] = uploadFile($filesystem);
        $update = $this->imageService->updateAndFetch($request->input('image_id'), $input);
        if ($update)
            return success('Update successfully done', $update);
        else
            return failed('An Unknown Error Is Happened');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteImageRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DeleteImageRequest $request)
    {
        $delete = $this->imageService->delete($request->input('image_id'));
        if ($delete)
            return success('Image Delete Successfully', $delete);
        else
            return failed('An Unknown Error Is Happened');
    }

    public function syncImage(SyncImageRequest $request)
    {
        $data = [];
        switch ($request->input('type')) {
            case 'product':
                $data = $this->syncProduct($request->input('image_ids'), $request->input('product_id'));
                break;
            case 'publisher':
                $data = $this->syncPublisher($request->input('image_ids'), $request->input('publisher_id'));
                break;
            case 'package':
                $data = $this->syncPackage($request->input('image_ids'), $request->input('package_id'));
                break;
        }
        return success('successfully attach images', $data);
    }
}
