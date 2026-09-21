<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 11:35 AM
 */

namespace App\Repositories\Order;


use App\Enums\BasketStatusEnum;
use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Models\Orientation;
use App\Models\Product;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Lcobucci\JWT\Builder;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    /**
     * OrderRepository constructor.
     *
     * @param Order $model
     */
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $inputs
     * @param array $basketId
     * @return Model|null
     */
    public function createWithRelation(array $inputs, array $basketId, array $subscriptionId): Model
    {
        $order = $this->model->query()->create($inputs);
        if (count($basketId) > 0)
            $order->baskets()->attach($basketId);
        elseif (count($subscriptionId) > 0)
            $order->subscriptions()->attach($subscriptionId);
        return $order;
    }

    /**
     * @param Request $request
     * @return Collection
     */
    public function readAll(Request $request): Collection
    {
        return $this->model->query()
            ->with(['baskets:id,product_id,package_id,price,quantity,type', 'baskets.product:id,title,price,type', 'baskets.package:id,title,price'])
            ->select(['id', 'full_price', 'created_at'])
            ->where('user_id', '=', $request->user()->id)
            ->where('status', OrderStatusEnum::COMPLETED()->value)
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): Model
    {
        return $this->model->query()->with(['payment', 'creditCodes'])->where('id', $id)->first();
    }

    /**
     * @param $price
     * @param $orderId
     * @param $creditCodePrice
     * @param $type
     * @return Model|null
     */
    public function updateOrderPriceWithCreditCode($price, $orderId, $creditCodePrice, $type)
    {
        if ($type == "amount") {
            $attribute['full_price'] = $price - $creditCodePrice;
        } elseif ($type == "percent") {
            $percent = $price * ($creditCodePrice / 100);
            $attribute['full_price'] = $price - $percent;
        }
        $attribute['is_used_credit_code'] = 1;
        return $this->updateAndFetch($orderId, $attribute);
    }

    /**
     * @param int $id
     * @param int $productId
     * @return mixed
     */
    public function existProductCodeInBasket(int $id, int $productId)
    {
        return $this->model::query()->where('id', $id)->with('baskets', function ($builder) use ($productId) {
            $builder->whereIn('product_id', $productId);
        })->first()->baskets;
    }

    /**
     * @param int $id
     * @return mixed
     */
    public function checkUsingCreditCode(int $id)
    {
        $orderId = $this->model->query()->where('id', $id)->first();
        return $orderId;
    }

    /**
     * @param Request $request
     * @return Collection|array
     */
    public function getAllOrders(Request $request): Collection|array
    {
        return $this->model->query()
            ->with(['user:id,name,phone', 'payment', 'baskets:id,quantity,price,product_id,package_id', 'baskets.product', 'baskets.package', 'address:id,address'])
            ->where('status', '=', OrderStatusEnum::COMPLETED()->value)
            ->whereDate('created_at', '>', Carbon::now()->subDays(5))->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder[]|Collection
     */
    public function getOrderOfLastMonth()
    {
        return $this->model->query()->select(["id", "full_price", "address_id", "user_id", "created_at"])->with(['user:id,name,phone', 'payment:id,order_id,full_price', 'baskets:id,quantity,price,product_id,package_id', 'baskets.product:id,title', 'baskets.package:id,title', 'address:id,address'])->whereDate('created_at', '>=', Carbon::now()->subMonth())->where('status', '=', OrderStatusEnum::COMPLETED()->value)->orderByDesc('id')->get();
    }

    public function getOrderOfToday()
    {
        return $this->model->query()->select(["id", "full_price", "address_id", "user_id", "created_at"])->with(['user:id,name,phone', 'payment:id,order_id,full_price', 'baskets:id,quantity,price,product_id', 'baskets.product:id,title', 'address:id,address'])->whereDate('created_at', '>', Carbon::now()->subWeeks(1))->where('status', '=', OrderStatusEnum::COMPLETED()->value)->get();
    }

    public function getBookOrderOfToday()
    {
        return $this->model->query()->select(["id", "full_price", "address_id", "user_id", "created_at"])->whereDate('created_at', '>', Carbon::now()->subDays(10))->with(['user:id,name,phone', 'payment:id,order_id,full_price', 'baskets:id,quantity,price,product_id,package_id', 'baskets.product', 'baskets.package', 'address:id,address'])->whereHas('baskets', function ($query) {
            $query->whereHas('product', function ($query) {
                $query->physicalBook();
            })->orWhere('package_id', "!=", null);
        })->where('status', '=', OrderStatusEnum::COMPLETED()->value)->get();
    }

    /**
     * @param array $orderIds
     * @return mixed
     */
    public function deleteAll(array $orderIds)
    {
        return $this->model->query()->whereIn('id', $orderIds)->delete();
    }

    /**
     * @param $id
     * @return mixed
     */
    public function creditCodeCost($id)
    {
        $order = $this->find($id);
        return $order->creditCodes()->first();
    }

    public function saleReportForPublisher($publisherId)
    {
        $orders = $this->model->query()->with('baskets.product')->where('status', '=', 'completed')->whereHas('baskets', function ($query) use ($publisherId) {
            $query->whereHas('product', function ($query) use ($publisherId) {
                $query->where('publisher_id', $publisherId);
            });
        })->get();
        $fullPrice = $orders->sum('full_price_after_discount');
        return [
            'order' => $orders,
            'full_price' => $fullPrice
        ];
    }

    /**
     * @param $creatorId
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection|mixed
     */
    public function saleReportForCreator($creatorId)
    {
        $orders = $this->model->query()->with('baskets.product')->where('status', '=', 'completed')->whereHas('baskets', function ($query) use ($creatorId) {
            $query->whereHas('product', function ($query) use ($creatorId) {
                $query->whereHas('creators', function ($query) use ($creatorId) {
                    $query->where('creator_id', $creatorId);
                });
            });
        })->get();
        $arrays = array();
        array_push($arrays, $orders[0]);
        $fullPrice = $orders->sum('full_price_after_discount');


        return [
            'order' => $arrays,
            'full_price' => $orders[0]->full_price
        ];
    }

    /**
     * @param $filter
     * @return \Illuminate\Database\Eloquent\Builder[]|Collection|mixed
     */
    public function getOrderPaymentsStatus($filter)
    {
        if ($filter != '') {
            return $this->model->query()->whereHas('payment', function ($builder) use ($filter) {
                $builder->where('status', $filter);
            })->get();
        } else {
            return $this->model->query()->with('payment')->get();
        }
    }

    /**
     * @param $filter
     * @return \Illuminate\Database\Eloquent\Builder[]|Collection|mixed
     */
    public function getOrderOfEachDriver($filter)
    {
        if ($filter != '') {
            return $this->model->query()->whereHas('payment', function ($builder) use ($filter) {
                $builder->where('driver', $filter);
            })->get();
        } else {
            return $this->model->query()->with('payment')->get();
        }
    }

    public function updateCreditCodeFlag($orderId, $userId)
    {
        $order = $this->find($orderId);
        $creditCode = $order->creditCodes()->first();
        if ($creditCode!=null)
        return $creditCode->user()->where('id', $userId)->update([
            "is_used_credit_code" => 1
        ]);
        return false;
    }
}
