<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;
    /**
     * OrderController constructor.
     * @param OrderService $orderService
     */
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * @return mixed
     */
    public function getAllOrders(Request $request)
    {
        return success('Show All Orders',$this->orderService->getAllOrders($request));
    }


    public function getOrderOfToday()
    {
        return success('show Order Of Today',$this->orderService->getOrderOfToday());
    }

    public function getBookOrderOfToday()
    {
        return success('show Order Of Today',$this->orderService->getBookOrderOfToday());
    }
    public function index(Request $request, \App\Services\AdminOrderService $orders)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:200',
            'seen' => 'nullable|in:true,false',
            'payment_status' => 'nullable|in:payed,pending,canceled,none',
            'order_status' => 'nullable|in:completed,progress,canceled',
            'gateway' => 'nullable|string|max:50',
            'page' => 'nullable|integer|min:1',
            'perPage' => 'nullable|integer|min:1|max:100',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d'.($request->filled('date_from') ? '|after_or_equal:date_from' : ''),
        ]);
        return success('سفارش‌ها', $orders->index($filters));
    }

    public function summary(\App\Services\AdminOrderService $orders)
    {
        return success('خلاصه سفارش‌ها', ['unseen_orders_count' => $orders->unseenCount(), 'gateways' => $orders->gateways()]);
    }

    public function show(Request $request, \App\Services\AdminOrderService $orders)
    {
        $request->validate(['order_id' => 'required|integer|min:1']);
        return success('جزئیات سفارش', $orders->show((int) $request->input('order_id')));
    }

    public function seen(Request $request, \App\Services\AdminOrderService $orders)
    {
        $request->validate(['order_id' => 'required|integer|min:1', 'seen' => 'required|boolean']);
        return success('وضعیت بررسی سفارش ثبت شد', $orders->markSeen((int) $request->input('order_id'), $request->boolean('seen')));
    }
}
