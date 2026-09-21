<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Mobile\DeleteMobileRequest;
use App\Http\Requests\admin\Mobile\ShowMobileRequest;
use App\Http\Requests\admin\Mobile\StoreMobileRequest;
use App\Http\Requests\admin\Mobile\UpdateMobileRequest;
use App\Services\SettingService;
use Illuminate\Http\Request;

class MobileController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Setting Show successfully',$this->settingService->read($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreMobileRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMobileRequest $request)
    {
        $inputs=request()->only([
           'setting_key',
            'setting_value'
        ]);
        $create=$this->settingService->create($inputs);
        if ($create){
            return success('Setting Create Successfully',$create);
        }else{
            return failed('An Unknown Error is happened');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowMobileRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowMobileRequest $request)
    {
        return success('Setting Show successfully',$this->settingService->show($request->input('setting_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateMobileRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMobileRequest $request)
    {
        $inputs=request()->only([
            'setting_key',
            'setting_value'
        ]);
        $update=$this->settingService->updateAndFetch($request->input('setting_id'),$inputs);
        if ($update){
            return success('Setting Create Successfully',$update);
        }else{
            return failed('An Unknown Error is happened');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteMobileRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteMobileRequest $request)
    {
        $delete=$this->settingService->delete(request('id'));
        if ($delete){
            return success('Setting Create Successfully',$delete);
        }else{
            return failed('An Unknown Error is happened');
        }
    }
}
