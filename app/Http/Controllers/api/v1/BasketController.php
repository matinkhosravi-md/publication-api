<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\basket\DeleteBasketRequest;
use App\Http\Requests\basket\StoreBasketRequest;
use App\Http\Requests\basket\UpdateBasketRequest;
use App\Models\Basket;
use App\Services\BasketService;
use App\Services\PackageService;
use App\Services\ProductService;
use App\Services\SubscriptionService;
use App\Traits\CheckForTransfer;
use App\Traits\OrderFullPrice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Psy\Util\Json;

class BasketController extends Controller
{
    use CheckForTransfer, OrderFullPrice;

    private BasketService $basketService;
    private ProductService $productService;
    private PackageService $packageService;
    private SubscriptionService $subscriptionService;

    /**
     * UserController constructor.
     * @param BasketService $basketService
     * @param ProductService $productService
     * @param PackageService $packageService
     * @param SubscriptionService $subscriptionService ;
     */

    public function __construct(BasketService $basketService, ProductService $productService, PackageService $packageService, SubscriptionService $subscriptionService)
    {
        $this->basketService = $basketService;
        $this->productService = $productService;
        $this->packageService = $packageService;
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
        return success('سبدخرید با موفقیت نمایش داده شد.', [$this->basketService->read($request), 'fullPrice' => self::getFullPriceOfBasket($request->user()->id)]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreBasketRequest $request
     * @return JsonResponse
     */
    public function store(StoreBasketRequest $request): JsonResponse
    {
        $inputs = $request->validated();
        $product = $request->filled('product_id') ? $this->productService->find($request->input('product_id')) : null;
        if (!$product || !$product->isPhysicalBook()) $inputs['quantity'] = 1;
        if ($product && $product->isPhysicalBook()) $inputs['is_used_windows_player'] = 0;
        $inputs['user_id'] = $request->user()->id;
        $checkPhysicalOrEbook = $this->physicalOrEbookInBasket($request);
        if ($checkPhysicalOrEbook != null)
            return $checkPhysicalOrEbook;
        $basket = $this->basketService->userHasThisProductBefore($inputs);
        if (isset($basket->id))
            return $this->userHasThisProductBefore($inputs, $basket);

        $inputs['price'] = $product && $product->isPhysicalBook() ? $product->price_after_discount : $this->calculatePrice($request);
        $store = $this->basketService->create($inputs);
        if ($store) {
            return success('محصول با موفقیت به سبد خرید شما اضافه شد.', $store);
        } else {
            return failed('خطایی رخ داده است.', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBasketRequest $request
     * @return JsonResponse
     */
    public function update(UpdateBasketRequest $request): JsonResponse
    {
        $basket = Basket::where('user_id', $request->user()->id)->where('status', 'pending')->findOrFail($request->input('id'));
        $inputs = $request->only('quantity');
        if (!$basket->product || !$basket->product->isPhysicalBook()) $inputs['quantity'] = 1;
        $update = $this->basketService->updateAndFetch($basket->id, $inputs);
        if ($update) {
            return success('Update address successfully completed.', $update);
        }
        return failed('خطایی رخ داده است.', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteBasketRequest $request
     * @return JsonResponse
     */
    public function destroy(DeleteBasketRequest $request): JsonResponse
    {
        $delete = $this->basketService->delete($request->input('id'));
        if ($delete) {
            return success('Basket Item Deleted Successfully', $delete);
        } else {
            return failed('خطایی رخ داده است.', 500);
        }

    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function buy(Request $request): JsonResponse
    {
        $productId = $this->basketService->pluckProduct($request->input('id'));
        $checkProducts = self::checkProducts($productId);
        if ($checkProducts) {
            return success('Buy Has Transfer', $checkProducts);
        } else {
            return success('Buy Is Digital', $checkProducts);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function countBasketItemOfUser(Request $request): JsonResponse
    {
        $countBasket = $this->basketService->countBasketItemByUserId($request->user()->id);

        return success('count Basket Item Of User', compact('countBasket'));
    }

    /**
     * @param $productId
     * @param $userId
     * @return mixed
     */
    protected function checkEBookIsReady($productId, $userId): mixed
    {
        $products = $this->productService->find($productId);
        return $this->basketService->checkEBookIsReady($products->parent_id, $userId);
    }

    protected function physicalOrEbookInBasket(Request $request)
    {
        if ($request->has('product_id') && $this->basketService->checkPhysicalBookIsReady($request->input('product_id'), $request->user()->id) == 1) {
            return failed('شما کتاب فیزیکی این محصول را در سبد خرید دارید',);
        }
        if ($request->has('product_id') && $this->checkEBookIsReady($request->input('product_id'), $request->user()->id) == 1) {
            return failed('شما کتاب الکترونیکی این محصول را در سبد خرید دارید',);
        }
    }

    protected function userHasThisProductBefore($inputs, $basket)
    {
        $productIds = isset($inputs['product_id']) ? [$inputs['product_id']] : [];
        if (!empty($inputs['package_id']) || $this->checkProducts($productIds) == 0) {
            return failed('شما این محصول را در سبد خرید دارید',);
        }
        $attribute["quantity"] = min(127, $basket->quantity + ($inputs['quantity'] ?? 1));
        return success('سبد خرید شما با موفقیت به روز شد.', $this->basketService->updateAndFetch($basket->id, $attribute));
    }

    protected function calculatePrice(Request $request)
    {
        if ($request->has('product_id'))
            return $this->productService->price($request->input('product_id'), $request->input('is_used_windows_player'));
        if ($request->has('package_id'))
            return $this->packageService->price($request->input('package_id'), $request->input('is_used_windows_player'));
    }
}
