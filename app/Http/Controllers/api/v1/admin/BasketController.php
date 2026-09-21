<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Services\BaseService;
use App\Services\BasketService;
use Illuminate\Http\Request;

class BasketController extends Controller
{
    protected $basketService;

    public function __construct(BasketService $basketService)
    {
        $this->basketService = $basketService;
    }


    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrderByProductType(Request $request): \Illuminate\Http\JsonResponse
    {
        $result = $this->basketService->getOrderByProductType($request->input('type'));
        return success('data' , $result);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrderOfPackageType(): \Illuminate\Http\JsonResponse
    {
        $result = $this->basketService->getOrderOfPackageType();
        return success('data' , $result);
    }
}
