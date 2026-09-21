<?php

namespace App\Http\Controllers\api\v1\publisher;

use App\Http\Controllers\Controller;
use App\Services\CheckoutService;
use App\Traits\CheckOutSaleReport;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    use CheckOutSaleReport;
    protected $checkoutService;

    public function __construct(CheckoutService $checkoutService)
    {
        $this->checkoutService = $checkoutService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        return success('Index Checkout Successfully', $this->checkoutService->read($request));
    }

    public function showReportOfSale(Request $request)
    {
         $reportSale = $this->saleReportOfPublisherShare($request->user()->id);
        $reportSale["sharingPayedPrice"] = $this->checkoutService->sumPrice($request->user()->id);
        return success('Show Report Of Sale Successfully', $reportSale);
    }
}
