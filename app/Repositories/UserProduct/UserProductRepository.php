<?php

namespace App\Repositories\UserProduct;


use App\Models\User;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isEmpty;

class UserProductRepository extends BaseRepository implements UserProductRepositoryInterface
{

    /**
     * UserProductService constructor.
     *
     * @param $user
     */
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    /**
     * @param int $userId
     * @param array $productIds
     * @return mixed
     */
    public function syncUserProduct(int $userId, array $productIds, bool $vipCustomer): mixed
    {
        $user = $this->model->find($userId);
        $existing = \Illuminate\Support\Facades\DB::table('user_has_products')->where('user_id', $userId)->pluck('product_id')->all();
        $missing = array_values(array_diff(array_unique($productIds), $existing));
        if (!$vipCustomer) {
            // A direct purchase upgrades subscription access without losing its license.
            \Illuminate\Support\Facades\DB::table('user_has_products')->where('user_id', $userId)
                ->whereIn('product_id', $productIds)->where('vip_customer', 1)->update(['vip_customer' => 0]);
        }
        $user = $user->userHasProducts()->attach($missing, ['vip_customer' => $vipCustomer]);
        return $user;
    }


    /**
     * @param $userId
     * @param $productIds
     * @param $license
     * @return mixed
     */
    public function syncProductLicense($userId, $productIds, $license): mixed
    {
        $user = $this->model->find($userId);
        $user = $user->userHasProducts()->syncWithoutDetaching(array_fill_keys(array_unique($productIds), ['license' => $license]));
        return $user;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readLatest(Request $request): mixed
    {
        $user = $this->model->query()->where('id', $request->user()->id)->first();
        $user = $user->userHasProducts($request)->scopes(['parent'])->with('images');
        if ($request->has('type')) {
            $user = $user->where('type', $request->input('type'));
        }
        return $user->get();
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function readWatchlist(Request $request)
    {
        $user = $this->model->query()->where('id', $request->user()->id)->first();
        $user = $user->userHasWatchlist()->with('images')->scopes(['parent']);
        if ($request->has('type')) {
            $user = $user->where('type', $request->input('type'));
        }
        return $user->get();
    }

    public function userHasBuy(Request $request):int
    {
        return $this->model->query()->where('id', $request->user()->id)->whereHas('userHasProducts', function ($query) use ($request) {
            $query->where('product_id', $request->input('product_id'));
        })->count();
    }

    public function userHasBuyArray(Request $request):mixed
    {
//        $productIds[]=$request->input('product_id');
//        return $productIds;
        return $this->model->query()->where('id', $request->user()->id)->whereHas('userHasProducts', function ($query) use ($request) {
            $query->whereIn('product_id', $request->input('product_id'));
        })->count();
    }


    /**
     * @param $userId
     * @return mixed
     * @return Model
     */
    public function getUserInfo($userId): Model
    {
        return $this->model->query()->where('id', $userId)->first();
    }

    public function getProductsByUserId(int $userId)
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return collect(); // اگر کاربر نبود، لیست خالی
        }

        return $user->userHasProducts; // محصولاتی که کاربر دسترسی داره
    }


    public function attach($userId, $productId)
    {
        $user = User::findOrFail($userId);
        $user->userHasProducts()->attach($productId);
    }

    public function detach($userId, $productId)
    {
        $user = User::findOrFail($userId);
        $user->userHasProducts()->detach($productId);
    }

    public function isInLibrary($userId, $productId)
    {
        $user = User::findOrFail($userId);
//        dd();
//        return $user->products->where('id', $productId)->exists();
        return $user->userHasProducts->where('id', $productId)->first()!=null;
    }




}
