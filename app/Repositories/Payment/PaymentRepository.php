<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 9/13/2021
 * Time: 4:51 PM
 */

namespace App\Repositories\Payment;


use App\Enums\BasketStatusEnum;
use App\Enums\OrderStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Product;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    /**
     * PaymentRepository constructor.
     * @param Payment $model
     */
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function showByTransactionId(Request $request)
    {
        $payment = $this->model->query()->with('order');
        if ($request->has('iN')) {
            $payment = $payment->where('transactionId', $request->input('iN'));
        }
        if ($request->has('Token')) {
            $payment = $payment->where('transactionId', $request->input('Token'));
        }
        if ($request->has('providerId')) {
            $payment = $payment->where('uuid', $request->input('providerId'));
        }
        if (!($request->has('iN')) && !($request->has('Token')) && !($request->has('providerId'))) {
            $payment = $payment->where('uuid', $request->input('ResNum'));
        }
        return $payment->first();
    }

    /**
     * @param Model $payment
     * @param $attributes
     * @return Model|mixed|null
     */
    public function updatePaymentWithRelation(Model $payment, $attributes)
    {
        $payment->order()->update([
            'status' => 'completed',
        ]);
        $payment->order()->first()->baskets()->update([
            'status' => BasketStatusEnum::ORDERED()->value,
        ]);
        return $this->updateAndFetch($payment->id, $attributes);
    }

    /**
     * @param $paymentId
     * @return mixed
     */
    public function getProductIdOfPayment($paymentId)
    {
        $payment = $this->show($paymentId);
        $order = $payment->order()->first();
        $productIds = array();
        $baskets = $order->baskets()->get()->map(function ($item) use ($productIds) {
            if ($item->product_id != null) {
                $product = Product::find($item->product_id);
                // Standalone print editions have no digital entitlement to deliver.
                if ($product && $product->isPhysicalBook() && !$product->parent_id) return [];
                $parent = $product && $product->isPhysicalBook() ? $product : null;
                if ($parent != null)
                    array_push($productIds, $parent->parent_id);
                else
                    array_push($productIds, $item->product_id);
            } elseif ($item->package_id != null) {
                $packages = Package::query()->where('id', $item->package_id)->first();
                return $products = $packages->products()->get()
                    ->map(function ($item) use ($productIds) {
                        if ($item->isPhysicalBook() && !$item->parent_id) return [];
                        if ($item->parent_id != null)
                            array_push($productIds, $item->parent_id);
                        else
                            array_push($productIds, $item->id);

                        return $productIds;
                    });
            }
            return $productIds;
        })->flatten()->toArray();
        return $baskets;
    }

    /**
     * @param $transactionId
     * @return mixed
     */
    public function getUserIdOfPayment($paymentId)
    {
        $payment = $this->show($paymentId);
        return $payment->order()->first()->user_id;
    }

    /**
     * @param $transactionId
     * @return mixed
     */
    public function getWindowsPlayerProductIdOfPayment($paymentId)
    {
        $payment = $this->show($paymentId);
        $order = $payment->order()->first();
        return $order->baskets()->where('is_used_windows_player', 1)->get()->map(function ($item) {
            return $item->product_id;
        })->toArray();
    }

    /**
     * @param $perPage
     * @param $status
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll($perPage, $status)
    {
        $payments = $this->model->query();
        if ($status != '')
            $payments = $payments->where('status', $status);
        return $payments->paginate($perPage);
    }

    /**
     * @param $paymentId
     * @return \Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function show($paymentId)
    {
        return $this->model->query()->with(['order.baskets.product'])->where('id', $paymentId)->first();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder[]|Collection
     */
    public function getPaymentOfLastMonth()
    {
        return $this->model->query()->with('order.baskets.product')->whereDate('created_at', '>=', Carbon::now()->subMonth())->where('status', '=', 'completed')->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getPaymentOfToday()
    {
        return $this->model->query()->with('order.baskets.product')->whereDate('created_at', '>', Carbon::yesterday())->where('status', '=', 'completed')->get();
    }

    public function saleReport(Request $request)
    {
        $products = $this->model->query()->orderByDesc('id')->where('status', PaymentStatusEnum::PAYED()->value);
        if ($request->has('publisher_id'))
            $products = $products->with('order.baskets.product.publisher');
        else
            $products = $products->with('order.baskets.product');
        $products = $products->whereHas('order', function ($query) use ($request) {
            $query->where('status', '=', 'completed')
                ->whereHas('baskets', function ($builder) use ($request) {
                    $builder->where('status', '=', BasketStatusEnum::ORDERED()->value)->whereHas('product', function ($query) use ($request) {
                        $products = $query;
                        if ($request->has('product_id'))
                            $products = $query->where('id', $request->input('product_id'));
                        if ($request->has('type'))
                            $products = $products->where('type', $request->input('type'));
                        if ($request->has('publisher_id'))
                            $products = $products->where('publisher_id', $request->input('publisher_id'));
                        return $products;
                    });
                });
        });
//        if (!$request->has('share'))
        return [
            "data" => $products->paginate(),
            "count" => $products->count(),
            "full_price" => $products->sum('full_price'),
            "full_price_share" => $request->has('share') == true ? ($products->sum('full_price') * $request->input('share')) / 100 : $products->sum('full_price'),
        ];
    }

    public function getDashboardInformation(Request $request)
    {
        $payments = $this->model->query();
        if ($request->has('publisher_id'))
            $payments = $payments->whereHas('order', function ($query) use ($request) {
                $query->where('status', '=', 'completed')
                    ->whereHas('baskets', function ($builder) use ($request) {
                        $builder->where('status', '=', BasketStatusEnum::ORDERED()->value)->whereHas('product', function ($query) use ($request) {
                            $products = $query;
                            if ($request->has('publisher_id'))
                                $products = $products->where('publisher_id', $request->input('publisher_id'));
                            return $products;
                        });
                    });
            });
        return [
            'count_all_payment' => $payments->count(),
            'count_last_month_payment' => $payments->whereDate('created_at', '>=', Carbon::now()->subMonth())->count(),
        ];
    }


    public function getPublisherDashboardInformation(Request $request)
    {
        return $this->model->query()->where('status', PaymentStatusEnum::PAYED()->value)->whereHas('order', function ($query) use ($request) {
            $query->where('status', '=', 'completed')
                ->whereHas('baskets', function ($builder) use ($request) {
                    $builder->where('status', '=', BasketStatusEnum::ORDERED()->value)->whereHas('product', function ($query) use ($request) {
                        $products = $query;
                        if ($request->has('publisher_id'))
                            $products = $products->where('publisher_id', $request->input('publisher_id'));
                        return $products;
                    });
                });
        })->sum('full_price');
    }

//    public function read($userId)
//    {
//        return $this->model->query()->orderByDesc('id')->whereHas('order', function ($query) use ($userId) {
//            $query->where('user_id', $userId)->where('status', OrderStatusEnum::COMPLETED()->value);
//        })->where('status', PaymentStatusEnum::PAYED()->value)->paginate();
//    }

    public function getSubscriptionId($paymentId)
    {
        $payment = $this->show($paymentId);
        $order = $payment->order()->first();
        $subscription = $order->subscriptions()->orderByDESC('id')->first();
        if ($subscription != null)
            return $subscription->id;
        return null;
    }
}
