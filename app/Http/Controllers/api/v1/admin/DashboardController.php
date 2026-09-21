<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Enums\BasketStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Basket;
use App\Models\Payment;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\ProductService;
use App\Traits\DashboardInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use DashboardInformation;

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function index(Request $request)
    {
        if ($request->has('publisher_id')) {
            $fullPrice = $this->accountantInformation($request);
            $shareSale = round(($request->input('share') * $fullPrice) / 100);
            $payedPrice = $this->checkoutInformation($request);
            $accountant = [
                'share_price' => $shareSale,
                'payed_price' => $payedPrice,
                'full_price' => $fullPrice
            ];
            return success('Dashboard Index Successfully', [
                'product_status_section' => $this->productInformation($request),
                'comment_section' => $this->commentInformation($request),
                'ticketing_section' => $this->ticketingInformation($request),
                'sale_section' => $this->paymentInformation($request),
                'sale_product_section' => $this->mostSaleInformation($request),
                'views_section' => $this->viewsInformation($request),
                'accountant_section' => $accountant
            ]);
        } else {
            $orderSummary = app(\App\Services\UserService::class)->hasRole($request->user()->id, 'admin')
                ? ['unseen_orders_count' => app(\App\Services\AdminOrderService::class)->unseenCount()] : [];
            return success('Dashboard Index Successfully', array_merge($orderSummary, [
                'product_status_section' => $this->productInformation($request),
                'comment_section' => $this->commentInformation($request),
                'ticketing_section' => $this->ticketingInformation($request),
                'sale_section' => $this->paymentInformation($request),
                'sale_product_section' => $this->mostSaleInformation($request),
                'views_section' => $this->viewsInformation($request),
            ]));

        }

    }
}
