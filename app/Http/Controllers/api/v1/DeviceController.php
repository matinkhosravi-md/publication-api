<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\device\DestroyDeviceRequest;
use App\Http\Requests\device\ShowDeviceRequest;
use App\Http\Requests\device\StoreDeviceRequest;
use App\Http\Requests\device\UpdateDeviceRequest;
use App\Services\DeviceService;
use App\Traits\DeviceCheckForUser;
use App\Traits\UserDeviceChange;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    use UserDeviceChange, DeviceCheckForUser;
    protected $deviceService;

    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Device Index Successfully', $this->deviceService->read($request), 200);
    }


    /**
     * Display the specified resource.
     *
     * @param ShowDeviceRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowDeviceRequest $request)
    {
        return success('Device Show Successfully', $this->deviceService->show($request->input('id'), $request->user()->id), 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDeviceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DestroyDeviceRequest $request)
    {
        $delete = $this->deviceService->delete($request->input('id'));
        if ($delete) {
            $this->makeDeviceLimitAsClean($request->user()->id);
            $this->addDeviceChangeCount($request->user()->id);
        }
        return success('Device Deleted Successfully', $delete, 200);
    }
}
