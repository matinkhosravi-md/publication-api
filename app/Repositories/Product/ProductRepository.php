<?php

namespace App\Repositories\Product;

use App\Enums\BasketStatusEnum;
use App\Enums\CommentStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\ProductStatusEnum;
use App\Enums\ProductTypeEnum;
use App\Models\Product;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    /**
     * ProductRepository constructor.
     *
     * @param Product $model
     */
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $attributes
     * @param array $categories
     * @param array $creators
     * @param array $tags
     * @param array $images
     * @return Model
     */
/*
    public function createWithRelations(array $attributes, array $categories, array $creators, array $tags, array $images): Model
    {
//dd('ta inja omad');
	$product = $this->model->query()->create($attributes);
        //dd($images,$product->images());
        $product->categories()->attach($categories);
        $product->creators()->attach($creators);
        $product->tags()->attach($tags);
        $product->images()->attach($images);
        return $product;
    }
*/

public function createWithRelations(array $attributes, array $categories, array $creators, array $tags, array $images): Model
{
    $attributes += ['discount_type' => 'amount', 'discount' => 0];
    $product = $this->model->query()->create($attributes);

    $product->categories()->attach($categories);

    $creatorData = collect($creators)->mapWithKeys(function ($item) {
        return [
            $item['creator_id'] => ['role' => $item['role'] ?? '']
        ];
    })->toArray();

    $product->creators()->attach($creatorData);

    $product->tags()->attach($tags);
    $product->images()->attach($images);

    return $product;
}
//taghiir dadam ke naghshe padid avarande ro ham sabt kone
    /**
     * @param int $productId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findApprovedComments(int $productId)
    {
        $product = $this->find($productId);

        return $product->comments()
            ->where('status', CommentStatusEnum::APPROVED())
            ->get();
    }


    /**
     * @param int $id
     * @param $windowsPlayerStatus
     * @return \Illuminate\Database\Eloquent\HigherOrderBuilderProxy|mixed
     */
    public function price(int $id, $windowsPlayerStatus)
    {
        if ($windowsPlayerStatus != 0) {
            return $this->model->query()->where('id', $id)->first()->price_after_windows_player;
        }
        return $this->model->query()->where('id', $id)->first()->price_after_discount;
    }

    /**
     * @param Request $request
     * @param $type
     * @return mixed
     */

/*
    public function readAll(Request $request, $type)
    {
        if ($type == 'user') {
            if ($request->has('perPage')) {
                if ($request->input('page') <= 2)
                    return $this->model->query()->with(['tags', 'images'])
                        ->where('parent_id', '=', null)
                        ->where('status', '=', ProductStatusEnum::ENABLE()->value)
                        ->orderByDesc('id')
                        ->paginate($request->input('perPage'));
                return [];
            } else {
                return $this->model->query()->with(['tags', 'images'])
                    ->where('parent_id', '=', null)
                    ->where('status', '=', ProductStatusEnum::ENABLE()->value)
                    ->orderByDesc('id')
                    ->paginate();
            }
        }
$results= null === $request->get('q') ? $this->model->query() : $this->model->query()->where('title','LIKE' , "%{$request->get('q')}%" )->orWhere('description','LIKE',"%{$request->get('q')}%");
        return $results
            ->with(['tags', 'images', 'publisher', 'creators'])
            ->where('parent_id', '=', null)
            ->orderByDesc('id')
            ->paginate($request->input('perPage'));


    }
*/

/*
public function readAll(Request $request, $context)
{
    // مسیر اپلیکیشن
    if ($context === 'user') {
        if ($request->has('perPage')) {
            if ((int) $request->input('page') <= 2) {
                return $this->model->query()
                    ->with(['tags', 'images'])
                    ->whereNull('parent_id')
                    ->where('status', ProductStatusEnum::ENABLE()->value)
                    ->orderByDesc('id')
                    ->paginate($request->input('perPage'));
            }

            return [];
        }

        return $this->model->query()
            ->with(['tags', 'images'])
            ->whereNull('parent_id')
            ->where('status', ProductStatusEnum::ENABLE()->value)
            ->orderByDesc('id')
            ->paginate();
    }

    // مسیر پنل ادمین
    $query = $this->model->query();

    if ($request->filled('q')) {
        $search = $request->input('q');

        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    $productType = $request->input('type');

    if (in_array($productType, ['book', 'sound', 'video', 'e-book'], true)) {
        $query->where('type', $productType);
    }

    return $query
        ->with(['tags', 'images', 'publisher', 'creators'])
        ->whereNull('parent_id')
        ->orderByDesc('id')
        ->paginate($request->input('perPage'));
}
*/


public function readAll(Request $request, $context)
{
    // این بخش مربوط به موبایل است و بدون تغییر باقی می‌ماند تا مشکلی برای اپ پیش نیاید
    if ($context === 'user') {
        if ($request->has('perPage')) {
            if ((int) $request->input('page') <= 2) {
                return $this->model->query()
                    ->with(['tags', 'images'])
                    ->parent()
                    ->where('status', ProductStatusEnum::ENABLE()->value)
                    ->orderByDesc('id')
                    ->paginate($request->input('perPage'));
            }

            return [];
        }

        return $this->model->query()
            ->with(['tags', 'images'])
            ->parent()
            ->where('status', ProductStatusEnum::ENABLE()->value)
            ->orderByDesc('id')
            ->paginate();
    }

    // بخش مربوط به پنل ادمین (Admin Panel)
    $query = $this->model->query();

    // ۱. فیلتر جستجوی متنی
    if ($request->filled('q')) {
        $search = $request->input('q');
        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    // ۲. فیلتر نوع محصول (Type)
    $productType = $request->input('type');
    if (in_array($productType, ['book', 'sound', 'video', 'e-book', 'physical_book', 'electronic_book'], true)) {
        $query->catalogType($productType);
    }

    // ۳. فیلتر وضعیت محصول (Status - فعال یا غیرفعال)
    if ($request->filled('status')) {
        $status = $request->input('status');
        if (in_array($status, ['enable', 'disable'], true)) {
            $query->where('status', $status);
        }
    }

    // ۴. فیلتر ناشر (Publisher ID)
    if ($request->filled('publisher')) {
        $query->where('publisher_id', $request->input('publisher'));
    }

    // بازگرداندن نتایج همراه با ارتباط‌ها و مرتب‌سازی
    return $query
        ->with(['tags', 'images', 'publisher', 'creators'])
        ->parent()
        ->orderByDesc('id')
        ->paginate($request->input('perPage'));
}




    /**
     * @param Request $request
     * @return mixed
     */
    public
    function readSeller(Request $request)
    {
        if ($request->has('perPage')) {
            if ($request->input('page') <= 2)
                return $this->model->query()
                    ->with(['tags', 'images'])
                    ->parent()
                    ->where('status', '=', ProductStatusEnum::ENABLE()->value)
                    ->orderByDesc('views')
                    ->paginate($request->input('perPage'), '*', '', $request->input('page'));
            return [];
        } else {
            return $this->model->query()
                ->with(['tags', 'images'])
                ->parent()
                ->where('status', '=', ProductStatusEnum::ENABLE()->value)
                ->orderByDesc('views')
                ->paginate(15, '*', '', $request->input('page'));
        }
    }

    /**
     * @param int $id
     * @return Model|null
     */
    public
    function show(int $id): Model
    {
        return $this->model->query()
            ->with(['tags', 'creators', 'images', 'children', 'parent', 'publisher', 'categories', 'courses'])
            ->where('id', $id)->first();
    }

    /**
     * @return array|string[]
     */
    public function getProductsByList($ids) : array
    {
        $products=$this->model->query()->whereIn('id',$ids)->pluck('title')->toArray();
        return $products;
    }

    /**
     * @param array $productId
     * @return mixed
     */
    public function checkProductIsBook(array $productId)
    {
        return $this->model->query()->whereIn('id', $productId)->where('status', '=', ProductStatusEnum::ENABLE()->value)->physicalBook()->count();
    }


    /**
     * @param int $id
     * @param $type
     * @return mixed
     */
    public function filterByCategory(int $id, $type): LengthAwarePaginator
    {
        $filter = $this->model->query()->scopes(['status', 'parent'])->with('images:id,path')->whereHas('categories', function (Builder $subQuery) use ($id) {
            $subQuery->where('category_id', $id);
        });
        if ($type !== '') {
            $filter = $filter->catalogType($type);
        }
        return $filter->orderByDesc('id')->paginate(10);
    }


    /**
     * @param string $key
     * @param string $type
     * @return array
     */
    public function search(string $key, string $type, string $searchIn = 'all'): array
    {
        $result = $this->model->query()->with('images')->orderByDesc('id');
        if ($type != '') $result->catalogType($type);
        $result->where(function ($q) use ($key, $searchIn) {
            if ($searchIn === 'title') {
                $q->where('title', 'LIKE', "%{$key}%");
            } elseif ($searchIn === 'description') {
                $q->where('description', 'LIKE', "%{$key}%");
            } elseif ($searchIn === 'creators') {
                $q->whereHas('creators', function ($creator) use ($key) {
                    $creator->where('creators.name', 'LIKE', "%{$key}%");
                });
            } else {
                $q->where('title', 'LIKE', "%{$key}%")->orWhere('description', 'LIKE', "%{$key}%");
            }
        });
        return $result->scopes(['status', 'parent'])->get()->toArray();
    }


    /**
     * @param int $product_id
     * @return mixed
     */
    public
    function checkIsUsedCreditCode(int $product_id)
    {
        return $this->model->query()->where('id', $product_id)->with('productHasCreditCode', function ($item) {
            $item->where('product_has_credit_codes.deleted_at', null);
        })->first()->productHasCreditCode;
    }

    /**
     * @param $id
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public
    function similarProduct($id)
    {
        $product = $this->find($id);
        $product = $product->categories()->get()->pluck('id')->toArray();
        return $this->model->query()->where('id', '!=', $id)
            ->scopes(['status', 'parent'])
            ->whereHas('categories', function ($query) use ($product) {
                $query->whereIn('id', $product);
            })->with('images')->limit(4)->get();
    }

    /**
     * @param $id
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function recommendedProduct($id)
    {
        $product = $this->find($id);
        $product = $product->tags()->get()->pluck('id')->toArray();
        return $this->model->query()->where('id', '!=', $id)
            ->scopes(['status', 'parent'])
            ->whereHas('tags', function ($query) use ($product) {
                $query->whereIn('id', $product);
            })->with('images')->limit(4)->get();
    }

    /**
     * @param $id
     * @return int
     */
    public function hasBookmarkForThisUser($id)
    {
        return $this->model->query()->whereHas('bookmark', function ($query) use ($id) {
            $query->where('user_id', request()->user()->id)->where('product_id', $id);
        })->count();
    }


public function updateWithRelations(int $id, array $attributes, array $creators, array $tags, array $categories, array $images)
{
    $product = $this->updateAndFetch($id, $attributes);

    $product->categories()->syncWithoutDetaching($categories);

    $creatorData = collect($creators)->mapWithKeys(function ($item) {
        return [
            $item['creator_id'] => ['role' => $item['role'] ?? '']
        ];
    })->toArray();

    $product->creators()->syncWithoutDetaching($creatorData);

    $product->tags()->syncWithoutDetaching($tags);
    $product->images()->syncWithoutDetaching($images);

    return $product;
}


/*
    public
    function updateWithRelations(int $id, array $attributes, array $creators, array $tags, array $categories, array $images)
    {
        $product = $this->updateAndFetch($id, $attributes);
        $product->categories()->syncWithoutDetaching($categories);
        $product->creators()->syncWithoutDetaching($creators);
        $product->tags()->syncWithoutDetaching($tags);
//        $product->images()->syncWithoutDetaching($images);
        return $product;
    }
*/
    /**
     * @param $imageIds
     * @param $productId
     * @return mixed
     */
    public function syncImage($imageIds, $productId)
    {
        $product = $this->find($productId);
        $product->images()->attach($imageIds);
        return $product;
    }

    public function showByPublisherId(array $inputs, array $categoriesId, int $limit = null)
    {
        $products = $this->model->query()->scopes('status')->where('publisher_id', $inputs['publisher_id'])->whereHas('categories', function ($builder) use ($categoriesId) {
            $builder->whereIn('id', $categoriesId);
        })->with('images');
        if ($inputs["type"] != '')
            $products = $products->where('type', $inputs["type"]);
        $products->groupBy('type')->paginate();
    }

    public function incrementView($id)
    {
        return $this->model->query()->where('id', $id)->increment('views');
    }


    /**
     * @param $productId
     * @return \Illuminate\Support\Collection|mixed
     */
    public function checkProductWindowsPlayer($productId)
    {
        return $this->model->query()->where('id', $productId)->first()->windows_player;
    }

    public function getWindowsPlayerCourse(array $productIds)
    {
        return $this->model->query()->with('windowsPlayer')->whereIn('id', $productIds)->get()->pluck('windowsPlayer')->map(function ($item) {
            return $item->map(function ($item) {
                return $item->course_windows_player;
            });
        })->flatten(2);
    }

    public function getAll(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->scopes('status')->where('publisher_id', $request->input('publisher_id'));
        return $products->get();
    }

    public function getDashboardInformation(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return [
            'count_all_product' => $products->count(),
            'count_publish_product' => $this->model->query()->scopes('status')->get()->count(),
            'count_nonConsumer_product' => $this->nonConsumerCount($request),
            'count_disable_product' => $this->disableCount($request),
            'count_physicalBook_product' => $this->physicalBookCount($request),
            'count_video_product' => $this->videoCount($request),
            'count_sound_product' => $this->soundCount($request),
            'count_book_product' => $this->bookCount($request),
        ];
    }

    public function nonConsumerCount(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return $products->where('status', ProductStatusEnum::NON()->value)->count();
    }

    public function disableCount(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return $products->where('status', ProductStatusEnum::DISABLE()->value)->count();
    }

    public function physicalBookCount(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return $products->physicalBook()->count();
    }

    public function videoCount(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return $products->where('type', '=', ProductTypeEnum::VIDEO()->value)->count();
    }


    public function soundCount(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return $products->where('type', '=', ProductTypeEnum::Sound()->value)->count();
    }

    public function bookCount(Request $request)
    {
        $products = $this->model->query();
        if ($request->has('publisher_id'))
            $products = $products->where('publisher_id', $request->input('publisher_id'));
        return $products->where('type', '=', ProductTypeEnum::BOOK()->value)->count();
    }

    public function mostSaleInformation(Request $request)
    {
        $sales = DB::table('products')
            ->leftJoin('baskets', 'products.id', '=', 'baskets.product_id');
        if ($request->has('publisher_id'))
            $sales = $sales->where('publisher_id', $request->input('publisher_id'));
        $sales = $sales->selectRaw('products.title, COALESCE(sum(baskets.id),0) total')
            ->groupBy('products.id')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
        $sum = $sales->sum('total');
        return $percent = $sales->map(function ($item) use ($sum) {
            if ($sum == 0) {
                $round = 0;
            } else {
                $round = round(($item->total * 100) / $sum);
            }
            $collect = collect($item)->put('value', $round);
//             $collect=$collect->get('title');
            $collect = $collect->toArray();
            unset($collect["total"]);
            return $collect;
        });
    }

    public function getViewsInformation(Request $request)
    {
        $views = $this->model->query();
        if ($request->has('publisher_id'))
            $views->where('publisher_id', $request->input('publisher_id'));
        return [
            "views" => $views->sum('views'),
            "most_viewed" => $views->orderByDesc('views')->take(5)->get()
        ];

    }

    /**
     * @param $productId
     * @return bool|mixed
     */
    public function checkUserHasThisProduct($productId)
    {
        $product = $this->find($productId);
        return !!$product->userHasProducts()->first();
    }

    /**
     * @param $productIds
     * @return mixed
     */
    public function getProductsViews($productIds)
    {
        return $this->model->query()->whereIn('id', $productIds)->sum('views');
    }

    public function getVipProductIds()
    {
        return $this->model->query()->where('vip_product', '=', 1)->get()->pluck('id')->toArray();
    }


}
