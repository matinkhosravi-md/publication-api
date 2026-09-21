<?php
/**
 * Created by PhpStorm.
 * User: majid
 * Date: 7/17/2021
 * Time: 4:00 PM
 */

namespace App\Repositories\Basket;


use App\Enums\BasketStatusEnum;
use App\Enums\BasketTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\ProductTypeEnum;
use App\Models\Basket;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BasketRepository extends BaseRepository implements BasketRepositoryInterface
{
    /**
     * BasketService constructor.
     * @param Basket $model
     */
    public function __construct(Basket $model)
    {
        parent::__construct($model);
    }


    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function readAll(Request $request): LengthAwarePaginator
    {
        return $this->model->query()
            ->with(['product.images', 'package.images'])
            ->where('user_id', $request->user()->id)
            ->where('status', BasketStatusEnum::PENDING()->value)
            ->orderByDesc('id')->paginate(20);
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): ?Model
    {
        return $this->model->with(['product', 'package'])->where('id', $id)->first();
    }

    /**
     * @param array $basketId
     * @return mixed
     */
    public function getFullPriceOfUser(array $basketId)
    {
        return $this->model->query()->select(DB::raw('SUM(baskets.price * baskets.quantity) AS price_total'))->whereIn('id', $basketId)->first()->price_total;
    }


    /**
     * @param array $basketId
     * @return mixed
     */
    public function pluckProduct(array $basketId)
    {
        return $this->model->query()->whereIn('id', $basketId)->pluck('product_id')->toArray();

    }

    /**
     * @param array $basketId
     * @return mixed
     */
    public function pluckProductFromPackage(array $basketId)
    {
        return $this->model->query()->whereIn('id', $basketId)->where('package_id', '!=', null)->count();
    }

    /**
     * @param int $userId
     * @return array
     */
    public function readBasketIdOfUser(int $userId): array
    {
        return $this->model->query()->where('user_id', $userId)->where('status', BasketStatusEnum::PENDING()->value)->pluck('id')->toArray();
    }

    /**
     * @param $userId
     * @param $basketItem
     * @param $type
     * @param $creditPrice
     * @return mixed
     */
    public function updateBasketItemPrice($userId, $basketItem, $type, $creditPrice)
    {
        $attribute = array();
        if ($type == "amount") {
            $attribute['price'] = $basketItem->price - $creditPrice;
        } elseif ($type == "percent") {
            $percent = $basketItem->price * ($creditPrice / 100);
            $attribute['price'] = $basketItem->price - $percent;
        }
        $basketIds = $this->readBasketIdOfUser($userId);
        $response["basketItem"] = $this->updateAndFetch($basketItem->id, $attribute);
        $response["fullPrice"] = $this->getFullPriceOfUser($basketIds);
        return $response;
    }

    /**
     * @param int $userId
     * @param int $productId
     * @param int $orderId
     * @return \Illuminate\Database\Eloquent\Builder|Model|null|object
     */
    public function findProductId(int $userId, int $productId, int $orderId)
    {
        return $this->model->query()->whereHas('order', function ($query) use ($orderId) {
            $query->where('id', $orderId);
        })->where('user_id', $userId)->where('status', BasketStatusEnum::PENDING()->value)->where('product_id', $productId)->first();
    }

    /**
     * @param int $id
     * @return int
     */
    public function countBasketItem(int $id): int
    {
        return $this->model->query()->where('user_id', $id)->where('status', BasketStatusEnum::PENDING()->value)->count();
    }


    public function getOrderId($basketIds)
    {
        $order = $this->model->query();
        $order = $order->whereIn('id', $basketIds)->with('order');
        $orders = $order->get()->map(function ($item, $key) {
            return $item->order;
        });
        return $orders->map(function ($item, $key) {
            if (isset($item[0])) {
                return $item[0]->id;
            } else {
                return 'nothing';
            }
        })->toArray();
    }

    /**
     * @param array $attribute
     * @return Builder|Model|object|null
     */
    public function userHasThisProductBefore(array $attribute)
    {
        $basket = $this->model->query()
            ->where('user_id', $attribute['user_id'])->where('status', BasketStatusEnum::PENDING()->value);
        if (isset($attribute['product_id']))
            $basket = $basket->where('product_id', $attribute['product_id']);
        if (isset($attribute['package_id']))
            $basket = $basket->where('package_id', $attribute['package_id']);

        return $basket->first();
    }


    /**
     * @param string $type
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection|mixed
     */
    public function getOrderByProductType(string $type)
    {
        return $this->model->query()->where('status', BasketStatusEnum::ORDERED()->value)
            ->whereHas('product', function (Builder $builder) use ($type) {
                $builder->where('type', $type);
            })
            ->whereHas('order', function (Builder $builder) {
                $builder->where('status', '=', 'completed')->whereHas('payment', function (Builder $builder) {
                    $builder->where('status', PaymentStatusEnum::PAYED()->value);
                });
            })
            ->get()->loadSum('order', 'full_price');
    }


    /**
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection|mixed
     */
    public function getOrderOfPackageType()
    {
        return $this->model->query()->where('status', BasketStatusEnum::ORDERED()->value)->where('type', BasketTypeEnum::PACKAGE()->value)
            ->whereHas('order', function (Builder $builder) {
                $builder->where('status', 'LIKE', 'completed');
            })
            ->whereHas('order', function (Builder $builder) {
                $builder->where('status', '=', 'completed')->whereHas('payment', function (Builder $builder) {
                    $builder->where('status', PaymentStatusEnum::PAYED()->value);
                });
            })->get()->loadSum('order', 'full_price');
    }

    public function BasketReportForPublisherSale($publisherId)
    {
        return $this->model->query()->where('status', BasketStatusEnum::ORDERED()->value)
            ->whereHas('product', function ($query) use ($publisherId) {
                $query->where('publisher_id', $publisherId)->scopes('status');
            })
            ->whereHas('order', function ($query) {
                $query->where('status', '=', 'completed');
            })
            ->select(DB::raw('SUM(baskets.price * baskets.quantity) AS price_total'))->first()->price_total;
    }

    public function checkPhysicalBookIsReady($productId, $userId)
    {
        return $this->model->query()->where('user_id', $userId)->where('status', BasketStatusEnum::PENDING()->value)->whereHas('product', function ($query) use ($productId) {
            $query->where('parent_id', $productId)->where('type', ProductTypeEnum::BOOK()->value);
        })->count();
    }

    public function checkEBookIsReady($productId, $userId)
    {
        return $this->model->query()->where('user_id', $userId)->where('status', BasketStatusEnum::PENDING()->value)->whereHas('product', function ($query) use ($productId) {
            $query->where('id', $productId)->where('type', ProductTypeEnum::BOOK()->value);
        })->count();
    }

}
