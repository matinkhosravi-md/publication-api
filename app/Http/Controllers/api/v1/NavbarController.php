<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Services\NavbarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NavbarController extends Controller
{
    protected $navbarService;

    public function __construct(NavbarService $navbarService)
    {
        $this->navbarService = $navbarService;
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return success("آیتم های منو با موفقیت نمایش داده شدند", $this->navbarService->readAll($request));
    }

    /**
     * @param string $itemName
     * @return JsonResponse
     */
    public function children(string $itemName): JsonResponse
    {
        return success("", $this->navbarService->getNavbarChildren($itemName));
    }
}
