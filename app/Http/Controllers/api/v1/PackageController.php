<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\package\IndexPackageRequest;
use App\Http\Requests\package\ShowPackageRequest;
use App\Services\PackageService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
  protected  $packageService;

    public function __construct(PackageService $packageService)
    {
        $this->packageService=$packageService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexPackageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexPackageRequest $request)
    {
        $type = "user";
        return success('Package Show Successfully',$this->packageService->readAll($request,$type));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowPackageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowPackageRequest $request)
    {
        $this->packageService->incrementView($request->input('id'));
        $windows_player_show = $this->packageService->checkPackageWindowsPlayer($request->input('id'));

        return success('Package Show Successfully',[
            'package'=>$this->packageService->show($request->input('id')),
            'bookmark' => $this->packageService->hasBookmarkForThisUser($request->input('id')),
            'packageShow'=>true,
            'windows_player_show' => $windows_player_show
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLicensePrice(Request $request)
    {
        $input = $request->all();
        $price = config('constants.windowsPlayerPrice');
        if ($input['type'] == 'product') {
            return success('product price:' , $price);
        }
        elseif ($input['type'] == 'package') {
          $package = $this->packageService->find($input['id']);
          $price = $package->video_count * $price;
          return success('package price:' , $price);
        }
    }
}
