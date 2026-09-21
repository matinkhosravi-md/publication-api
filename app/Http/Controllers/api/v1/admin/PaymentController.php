<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Payment\DeletePaymentRequest;
use App\Http\Requests\admin\Payment\ShowPaymentRequest;
use App\Http\Requests\admin\product\SaleReportRequest;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    /**
     * OrderController constructor.
     * @param PaymentService $paymentService
     */
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $perPage = 15;
        $status = '';
        if ($request->has('perPage'))
            $perPage = $request->input('perPage');
        if ($request->has('status'))
            $status = $request->input('status');
        return success('Index Payment Successfully', $this->paymentService->readAll($perPage, $status));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowPaymentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowPaymentRequest $request)
    {
        return success('Show Payment Successfully', $this->paymentService->show($request->input('payment_id')));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeletePaymentRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeletePaymentRequest $request)
    {
        return success('Delete Payment Successfully', $this->paymentService->delete($request->input('paymentId')));
    }

    /**
     * @return mixed
     */
    public function getPaymentOfLastMonth()
    {
        return success('show Payment Of Last Month', $this->paymentService->getPaymentOfLastMonth());
    }

    public function getPaymentOfToday()
    {
        return success('show Payment Of Today', $this->paymentService->getPaymentOfToday());
    }

    public function saleReport(SaleReportRequest $request)
    {
        return success('Sale Report Successfully Done' ,$this->paymentService->saleReport($request));
    }
}
