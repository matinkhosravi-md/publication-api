<?php

namespace App\Repositories\Package;

use App\Enums\ProductStatusEnum;
use App\Models\Package;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorAlias;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PackageRepository extends BaseRepository implements PackageRepositoryInterface
{
    /**
     * PackageRepository constructor.
     *
     * @param Package $model
     */
    public function __construct(Package $model)
    {
        parent::__construct($model);
    }

    /**
     * @param Request $request
     * @param $type
     * @return mixed
     */
    public function readAll(Request $request, $type)
    {
        $packages = $this->model->query()->orderByDesc('id')->with(['images', 'tags']);
        if ($type == 'user') {
            if ($request->has('perPage')) {
                if ($request->input('page') <= 2)
                    return $packages->paginate($request->input('perPage'));
                else
                    return [];
            } else {
                return $packages->paginate();
            }
        }
        if ($request->input('all') == false)
            return $packages->paginate($request->input('perPage'));
        else
            return $packages->get();

    }

    /**
     * @param int $id
     * @return Model|null
     */
    public function show(int $id): Model
    {
        return $this->model->query()->where('id', $id)->with(['tags', 'images', 'products'])->first();
    }


    /**
     * @param int $id
     * @param $windowsPlayerStatus
     * @return mixed
     */
    public function price(int $id , $windowsPlayerStatus)
    {
        if ($windowsPlayerStatus != 0) {
            return $this->find($id)->price_after_windows_player;
        }
        return $this->find($id)->price_after_discount;
    }

    /**
     * @param string $key
     * @param string $type
     * @return array
     */
    public function search(string $key, string $type):array
    {
        $result = $this->model::query();
        $result = $result->whereHas('products', function ($query) use ($type) {
            $type == '' ? $query->where('status', '=', ProductStatusEnum::ENABLE()->value)->where('parent_id','=',null)->orderByDesc('id') : $query->where('status', '=', ProductStatusEnum::ENABLE()->value)->where('parent_id','=',null)->where('type', $type)->orderByDesc('id');
        });

        $result = $result->with(['products.images']);
        $result->where('title', 'LIKE', "%{$key}%");
        $package = $result->orWhere('description', 'LIKE', "%{$key}%");
        if ($package->count() == 0) {
            $result = $package->get()->map(function ($item, $key) {
                return $item->products[0];
            });
            $result->map(function ($item) use ($type) {
                unset($item["pivot"]);
            });
            return $result->unique()->toArray();
        }
        return [];
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginatorAlias
     */
    public function readAllHomePage(Request $request): LengthAwarePaginatorAlias
    {
        $total = 10;
        $perPage = 10;
        $page = $request->input('page');
        $users = $this->model->with(['images', 'tags'])->latest('id')->paginate();
        $users = new LengthAwarePaginator(
            $users->toArray()['data'],
            $users->total() < $total ? $users->total() : $total,
            $perPage,
            $page
        );
        return $users;
    }

    public function getProductIds($packageId)
    {
        $package = $this->find($packageId);
        $products = $package->products()->get()->map(function ($item) {
            return $item->id;
        })->toArray();
        return $products;
    }

    /**
     * @param $packageId
     * @return mixed
     */
    public function getProductId($packageId)
    {
        $package = $this->find($packageId);
        $products = $package->products()->first()->id;
        return $products;
    }

    /**
     * @param $imageIds
     * @param $packageId
     * @return mixed
     */
    public function syncImage($imageIds, $packageId)
    {
        $package = $this->find($packageId);
        $package->images()->attach($imageIds);
        return $package;
    }

    /**
     * @param array $packageId
     * @return array|mixed
     */
    public function getProductIdsByPackagesId(array $packageId)
    {
        $products = $this->model->query()->whereIn('id', $packageId)->with('products')->get()->pluck('products')->map(function ($item) {
            return $item->map(function ($value) {
                return $value->id;
            });
        })->flatten();
        return $products;
    }

    /**
     * @param $attributes
     * @param $tags
     * @param $products
     * @return Builder|Model
     */
    public function createWithRelations($attributes, $tags, $products)
    {
        $package = $this->model->query()->create($attributes);
        if ($tags != []) {
            $package->tags()->attach($tags);

        }
        $package->products()->attach($products);
        return $package;
    }

    /**
     * @param $packageId
     * @param $attributes
     * @param $tags
     * @param $products
     * @return int
     */
    public function updateWithRelations($packageId, $attributes, $tags, $products)
    {
        $package = $this->model->query()->where('id', $packageId)->update($attributes);
        if ($tags != []) {
            $package->tags()->syncWithoutDetaching($tags);

        }
        if ($products != [])
            $package->products()->syncWithoutDetaching($products);
        return $package;
    }

    /**
     * @param $id
     * @return int
     */
    public function hasBookmarkForThisUser($id)
    {
        return $this->model->query()->whereHas('bookmark', function ($query) use ($id) {
            $query->where('user_id', request()->user()->id)->where('package_id', $id);
        })->count();
    }

    public function incrementView($id)
    {
        return $this->model->query()->where('id',$id)->increment('views');
    }

    /**
     * @param $packageId
     * @return \Illuminate\Database\Eloquent\HigherOrderBuilderProxy|mixed
     */
    public function checkPackageWindowsPlayer($packageId)
    {
        return $this->model->query()->where('id' , $packageId)->first()->windows_player;
    }
}
