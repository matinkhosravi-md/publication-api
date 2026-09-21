<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\device\DeleteDeviceRequest;
use App\Http\Requests\admin\device\ShowDeviceRequest;
use App\Services\DeviceService;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    protected $deviceService;
    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService=$deviceService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Devices Show Successfully',$this->deviceService->readAll($request));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowDeviceRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowDeviceRequest $request)
    {
        return success("Device with id = {$request->input('device_id')} Show Successfully",$this->deviceService->show($request->input('device_id')));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteDeviceRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteDeviceRequest $request)
    {
        return success("Disable Device with id = {$request->input('device_id')} successfully done",$this->deviceService->delete($request->input('device_id')));
    }
}
