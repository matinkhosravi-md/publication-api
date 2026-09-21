<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Services\SalesRepresentativeService;
use Illuminate\Http\Request;

class SalesRepresentativeController extends Controller
{
    protected $SalesRepresentativeService;


    /**
     * @param SalesRepresentativeService $SalesRepresentativeService
     */
    public function __construct(SalesRepresentativeService $SalesRepresentativeService)
    {
        $this->SalesRepresentativeService = $SalesRepresentativeService;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $salesRepresentatives = $this->SalesRepresentativeService->readAll($request);
        return success("نمایندگان فروش با موفقیت نمایش داده شدند", $salesRepresentatives);
    }
}
