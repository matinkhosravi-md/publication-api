<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\order\DeleteOrderRequest;
use App\Http\Requests\order\ShowOrderRequest;
use App\Http\Requests\order\StoreOrderRequest;
use App\Http\Requests\order\UpdateOrderRequest;
use App\Services\BasketService;
use App\Services\OrderService;
use App\Services\SubscriptionService;
use App\Traits\CheckForTransfer;
use App\Traits\makeAddressPriority;
use App\Traits\OrderDeleteByBasketId;
use App\Traits\OrderFullPrice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use PDF;

class OrderController extends Controller
{
    use OrderFullPrice, makeAddressPriority, CheckForTransfer, OrderDeleteByBasketId;

    protected OrderService $orderService;
    protected BasketService $basketService;
    protected SubscriptionService $subscriptionService;

    public function __construct(OrderService $orderService, BasketService $basketService,SubscriptionService $subscriptionService)
    {
        $this->orderService = $orderService;
        $this->basketService = $basketService;
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return success('Order Show Successfully', $this->orderService->read($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreOrderRequest $request
     * @return JsonResponse
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $transfer_show = false;
        $inputs['user_id'] = $request->user()->id;
        $subscriptionId=[];
        $basketIds=[];
        if ($request->has('subscription_id')){
            $subscriptionId[]=$request->input('subscription_id');
            $inputs["full_price"]=$this->subscriptionService->find($request->input('subscription_id'))->price;
        }else{
            $basketIds = $this->basketService->readBasketIdOfUser($inputs['user_id']);
            $inputs["full_price"] = $this->basketService->getFullPriceOfUser($basketIds);
            $product_id = $this->basketService->pluckProduct($basketIds);
            $package_id = $this->basketService->pluckProductFromPackage($basketIds);
            $this->deleteAllOrderWithThisBasketIds($basketIds);
            $productTypeStatus = $this->checkProducts($product_id);
            if ($productTypeStatus > 0 || $package_id > 0){
                $transfer_show = true;
            }
        }
        $store = $this->orderService->createWithRelation($inputs, $basketIds,$subscriptionId);
        if ($store) {
            return success('سفارش با موفقیت ایجاد شد', compact('store', 'transfer_show'));
        } else {
            return failed('سفارش به درستی ایجاد نشد');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowOrderRequest $request
     * @return JsonResponse
     */
    public function show(ShowOrderRequest $request): JsonResponse
    {
        return success('Order Show Successfully', $this->orderService->show($request->input('id')));
    }


    /**
     * @param UpdateOrderRequest $request
     * @return JsonResponse
     */
    public function update(UpdateOrderRequest $request): JsonResponse
    {
        $inputs = $request->except('id');
        $inputs['user_id'] = $request->user()->id;
        $transferCost = 0;
        $taxCost = 0;
        $basket_id = $this->basketService->readBasketIdOfUser($inputs['user_id']);
        if ($request->has('transfer_id')) {
            $transferCost = self::getPriceOfTransfer($inputs['transfer_id']);
            $this->makeAddressPriority($request->input('address_id'));
        }
        if ($request->has('tax_id')) {
            $taxCost = $this->getPriceOfTax($inputs['tax_id']);
        }
        $inputs['full_price'] = $this->basketService->getFullPriceOfUser($basket_id) + $transferCost + $taxCost;
        $update = $this->orderService->updateAndFetch($request->input('id'), $inputs);
        if ($update) {
            return success('سفارش با موفقیت ویرایش شد', $update);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param DeleteOrderRequest $request
     * @return JsonResponse
     */
    public function destroy(DeleteOrderRequest $request): JsonResponse
    {
        $delete = $this->orderService->delete($request->input('id'));
        if ($delete) {
            return success('Order Deleted Successfully.', $delete);
        } else {
            return failed('Order Deleted UnSuccessfully.');
        }
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function makeFileFromOrder(Request $request): mixed
    {

        $imagePath = "/pdfs/";
        File::makeDirectory(public_path($imagePath), 0755, true, true);
        $filename = date('YmdHis') . uniqid() . '.pdf';
        $order = $this->orderService->show($request->input('order_id'));
        $pdf = PDF::loadView('invoice', compact('order'))->save(public_path("{$imagePath}/{$filename}"));
//        return PDF::loadView('invoice', compact('order'))->stream($filename);
        $link = "{$imagePath}/{$filename}";
        return success('Link Generated Successfully', compact('link'));
    }

    public function deleteAllOrderWithThisBasketIds(array $basketIds)
    {
        $orderIds = $this->getOrderIdWithThisBasketIds($basketIds);
        $this->orderService->deleteAllOrderIds($orderIds);
    }
}
