<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\creditCode\checkCodeRequest;
use App\Services\BasketService;
use App\Services\CreditCodeService;
use App\Services\OrderService;
use App\Traits\CreditCodeForOrder;
use App\Traits\OrderFullPrice;
use App\Traits\ProductCheckCreditCode;
use App\Traits\UpdateBasketIdPrice;
use App\Traits\UserCheckCreditCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Nullable;

class CreditController extends Controller
{
    use CreditCodeForOrder, UserCheckCreditCode, ProductCheckCreditCode, OrderFullPrice, UpdateBasketIdPrice;

    protected $creditCodeService;

    /**
     * CreditController constructor.
     * @param CreditCodeService $creditCodeService
     */
    public function __construct(CreditCodeService $creditCodeService)
    {
        $this->creditCodeService = $creditCodeService;
    }

    /**
     * @param checkCodeRequest $request
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function checkCreditCode(checkCodeRequest $request)
    {
        $user_id = $request->user()->id;
        $order_id = $request->input('order_id');
        $order = $this->checkOrderIsUsedCreditCode($order_id);
        if (!$order->is_used_credit_code) {
            $creditCode = $this->creditCodeService->findByCode($request->input('code'));
            if ($creditCode != null) {
                if ($creditCode->discount_amount <= $order->full_price) {
                    $this->creditCodeService->createRelationOrder($request->input('code'), $order_id);
                    if ($this->checkCreditCodeIsForProductOrUser($creditCode->id) == 'user') {
                        return $this->creditCodeForUser($request, $creditCode);
                    } else if ($this->checkCreditCodeIsForProductOrUser($creditCode->id) == 'product') {
                        $productId = $this->creditCodeService->getProductIdByRelationWithCreditCode($creditCode->id);
                        $basketItem = $this->findProductInBasket($user_id, $productId,$order_id);
                        if ($basketItem != null) {
                            return $this->creditCodeForProduct($request, $creditCode, $basketItem);
                        } else {
                            return failed('محصول شامل این تخفیف در سبد خرید شما وجود ندارد');
                        }
                    }
                }else{
                    return failed('مبلغ کد تخفیف شما از مبلغ سفارش بیشتر است.');
                }
            } else {
                return failed('کد تخفیف وارد شده وجود ندارد');
            }
        } else {
            return failed('در این سفارش قبلا از کد تخفیف استفاده شده است');
        }
    }


    /**
     * @param Request $request
     * @param $creditCode
     * @return mixed
     */
    public function creditCodeForUser(Request $request, $creditCode)
    {
        if ($this->creditCodeService->checkUserHasCreditCode($creditCode->id)->pivot->is_used_credit_code == 1) {
            return failed('این کد تخفیف قبلا استفاده شده است');
        } else {
//            $this->creditCodeService->updateFlag($creditCode,$request->user()->id);
            $input['is_used_credit_code'] = 1;
            $this->fetchAndUpdate($request->input('order_id'), $input);
            return success('کد تخفیف به درستی اعمال شد', $this->updateFullPriceOfOrder($request->input('order_id')));
        }
    }

    /**
     * @param Request $request
     * @param $creditCode
     * @param $basketItem
     * @return mixed
     */
    public function creditCodeForProduct(Request $request, $creditCode, $basketItem)
    {
        $response = '';
        if (!$this->checkCreditCodeStatusForProduct($basketItem->product_id)) {
            return failed('این کد تخفیف قبلا استفاده شده است');
        } else {
            if ($creditCode->discount_type == "amount") {
                $response = $this->updatePriceOfBasketItems($request->user()->id, $basketItem, $creditCode->discount_type, $creditCode->discount_amount);
            } elseif ($creditCode->discount_type == "percent") {
                $response = $this->updatePriceOfBasketItems($request->user()->id, $basketItem, $creditCode->discount_type, $creditCode->discount_percent);
            }
            $input['full_price'] = $response['fullPrice'];
            $input['is_used_credit_code'] = 1;
            $this->fetchAndUpdate($request->input('order_id'), $input);
        }
        return success('کد تخفیف به درستی اعمال شد', $this->updateFullPriceOfOrder($request->input('order_id')));
    }

    /**
     * @param int $id
     * @return string
     */
    protected function checkCreditCodeIsForProductOrUser(int $id)
    {
        if ($this->creditCodeService->checkUserHasCreditCode($id) != null) {
            return 'user';
        } else if ($this->creditCodeService->checkProductHasCreditCode($id) != null) {
            return 'product';
        }
    }

}
